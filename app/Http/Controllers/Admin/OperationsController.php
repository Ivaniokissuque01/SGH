<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EntityStatus;
use App\Enums\GuestType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Models\Consumption;
use App\Models\Employee;
use App\Models\Guest;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Services\ReservationScheduleService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controla as vistas operacionais e os resumos administrativos (incluindo o Balanço Geral).
 */
class OperationsController extends Controller
{
    public function reservations(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(ReservationStatus::values())],
        ]);
        $filters['search'] = trim($filters['search'] ?? '');

        $reservations = Reservation::query()
            ->with(['guest', 'reservationRooms.room.roomType'])
            ->when($filters['search'] !== '', function (Builder $query) use ($filters): void {
                $search = $filters['search'];

                $query->where(function (Builder $query) use ($search): void {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('reservation_code', 'like', "%{$search}%")
                        ->orWhereHas('guest', fn (Builder $query) => $query->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('reservationRooms.room', fn (Builder $query) => $query->where('room_number', 'like', "%{$search}%"));
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservations.list.index', [
            'reservations' => $reservations,
            'guests' => Guest::query()->orderBy('name')->get(),
            'rooms' => Room::query()
                ->with('roomType')
                ->where('status', RoomStatus::Available->value)
                ->orderBy('room_number')
                ->get(),
            'statuses' => ReservationStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function checkin(ReservationScheduleService $reservationSchedule): View
    {
        return view('admin.checkin.list.index', $reservationSchedule->forToday());
    }

    public function checkinReport(ReservationScheduleService $reservationSchedule): Response
    {
        $movements = $reservationSchedule->forToday();

        return Pdf::loadView('admin.checkin.report.index', [
            'arrivals' => $movements['arrivals'],
            'departures' => $movements['departures'],
            'inHouse' => $movements['inHouse'],
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-checkin-checkout.pdf');
    }

    /**
     * Centro de Relatórios com Balanço Geral consolidado de todos os módulos.
     */
    public function reports(Request $request, ReservationScheduleService $reservationSchedule): View
    {
        $filters = $this->validateReportPeriod($request);

        return view('admin.reports.list.index', $this->buildGeneralBalanceData($filters, $reservationSchedule));
    }

    /**
     * Exporta o Balanço Geral (resumo consolidado de todos os módulos) em PDF.
     */
    public function generalReport(Request $request, ReservationScheduleService $reservationSchedule): Response
    {
        $filters = $this->validateReportPeriod($request);
        $data = $this->buildGeneralBalanceData($filters, $reservationSchedule);
        $data['generatedAt'] = now();

        return Pdf::loadView('admin.reports.general.index', $data)
            ->setPaper('a4', 'landscape')
            ->download('balanco-geral.pdf');
    }

    public function settings(): View
    {
        $settings = Setting::query()->pluck('value', 'key');
        $currency = (string) $settings->get('hotel.currency', 'AOA');

        return view('admin.settings.list.index', [
            'settingsData' => [
                'name' => $settings->get('hotel.name', 'Hotel Miradouro'),
                'tax_id' => $settings->get('hotel.tax_id', '5417089241'),
                'address' => $settings->get('hotel.address', 'Avenida 4 de Fevereiro, Marginal de Luanda, Angola'),
                'currency' => $currency === 'AOA' ? 'Kz (AOA)' : $currency,
                'check_in_time' => $settings->get('operations.check_in_time', '14:00'),
                'check_out_time' => $settings->get('operations.check_out_time', '12:00'),
            ],
        ]);
    }

    public function updateSettings(UpdateSettingsRequest $request): RedirectResponse
    {
        $settings = $request->validated();

        DB::transaction(function () use ($settings): void {
            Setting::setValue('hotel.name', $settings['name'], 'hotel');
            Setting::setValue('hotel.tax_id', $settings['tax_id'] ?? '', 'hotel');
            Setting::setValue('hotel.address', $settings['address'], 'hotel');
            Setting::setValue('operations.check_in_time', $settings['check_in_time'], 'operations');
            Setting::setValue('operations.check_out_time', $settings['check_out_time'], 'operations');
        });

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Definições da unidade actualizadas.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateReportPeriod(Request $request): array
    {
        return $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);
    }

    /**
     * Agrega os indicadores de todos os módulos para o Balanço Geral.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    private function buildGeneralBalanceData(array $filters, ReservationScheduleService $reservationSchedule): array
    {
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;

        // Inventário de quartos e categorias
        $totalRooms = Room::query()->count();
        $activeRooms = Room::query()->where('status', '!=', RoomStatus::Inactive->value)->count();
        $availableRooms = Room::query()->where('status', RoomStatus::Available->value)->count();
        $occupiedRooms = Room::query()->where('status', RoomStatus::Occupied->value)->count();
        $reservedRooms = Room::query()->where('status', RoomStatus::Reserved->value)->count();
        $maintenanceOrCleaningRooms = Room::query()
            ->whereIn('status', [RoomStatus::Cleaning->value, RoomStatus::Maintenance->value])
            ->count();
        $occupancyRate = $activeRooms === 0 ? 0.0 : round(($occupiedRooms / $activeRooms) * 100, 1);

        $totalRoomTypes = RoomType::query()->count();
        $activeRoomTypes = RoomType::query()->where('status', true)->count();

        // Reservas (filtradas por data de check-in quando período definido)
        $reservationsQuery = Reservation::query()
            ->when($startDate, fn (Builder $q, string $d) => $q->whereDate('check_in_date', '>=', $d))
            ->when($endDate, fn (Builder $q, string $d) => $q->whereDate('check_in_date', '<=', $d));

        $totalReservations = (clone $reservationsQuery)->count();
        $activeReservationsCount = (clone $reservationsQuery)
            ->whereIn('status', ReservationStatus::activeValues())
            ->count();
        $completedReservationsCount = (clone $reservationsQuery)
            ->where('status', ReservationStatus::CheckedOut->value)
            ->count();
        $cancelledReservationsCount = (clone $reservationsQuery)
            ->whereIn('status', [ReservationStatus::Cancelled->value, ReservationStatus::NoShow->value])
            ->count();
        $reservationsAmount = (float) (clone $reservationsQuery)
            ->whereNotIn('status', [ReservationStatus::Cancelled->value, ReservationStatus::NoShow->value])
            ->sum('total_amount');

        // Recepção (Check-in / Check-out de hoje)
        $todayMovements = $reservationSchedule->forToday();

        // Serviços e Consumos
        $totalServices = Service::query()->count();
        $activeServices = Service::query()->where('active', true)->count();

        $consumptionsQuery = Consumption::query()
            ->when($startDate, fn (Builder $q, string $d) => $q->whereDate('consumed_at', '>=', $d))
            ->when($endDate, fn (Builder $q, string $d) => $q->whereDate('consumed_at', '<=', $d));

        $totalConsumptions = (clone $consumptionsQuery)->count();
        $consumptionsAmount = (float) (clone $consumptionsQuery)->sum(DB::raw('quantity * unit_price'));

        // Hóspedes, Funcionários e Contas de Acesso
        $totalGuests = Guest::query()->count();
        $corporateGuests = Guest::query()->where('type', GuestType::Corporate->value)->count();
        $individualGuests = $totalGuests - $corporateGuests;

        $totalEmployees = Employee::query()->count();
        $activeEmployees = Employee::query()->where('status', EntityStatus::Active->value)->count();

        $totalUsers = User::query()->count();
        $activeUsers = User::query()->where('is_active', true)->count();

        // Pagamentos (por estado e por atributo payment_method)
        $paymentsQuery = Payment::query()
            ->when($startDate, fn (Builder $q, string $d) => $q->whereDate('paid_at', '>=', $d))
            ->when($endDate, fn (Builder $q, string $d) => $q->whereDate('paid_at', '<=', $d));

        $paymentsCollection = (clone $paymentsQuery)->get(['payment_method', 'status', 'amount']);
        $totalPayments = $paymentsCollection->count();
        $paidPayments = $paymentsCollection->filter(fn (Payment $p): bool => $p->status === PaymentStatus::Paid);
        $totalReceived = (float) $paidPayments->sum('amount');

        $paymentsByMethod = collect(PaymentMethod::cases())
            ->map(function (PaymentMethod $method) use ($paidPayments, $totalReceived): array {
                $matched = $paidPayments->filter(fn (Payment $p): bool => $p->payment_method === $method);
                $sum = (float) $matched->sum('amount');

                return [
                    'method' => $method->value,
                    'label' => $method->label(),
                    'count' => $matched->count(),
                    'total' => $sum,
                    'share' => $totalReceived > 0 ? round(($sum / $totalReceived) * 100, 1) : 0.0,
                ];
            });

        $totalExpectedRevenue = $reservationsAmount + $consumptionsAmount;
        $pendingBalance = max(0.0, $totalExpectedRevenue - $totalReceived);
        $collectionRate = $totalExpectedRevenue > 0
            ? min(100.0, round(($totalReceived / $totalExpectedRevenue) * 100, 1))
            : 0.0;

        $periodParams = array_filter([
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        $moduleSummaries = [
            [
                'module' => 'Quartos',
                'title' => 'Relatório de Quartos (PDF)',
                'desc' => 'Inventário por categoria, piso, estado operacional e tarifa em Kz.',
                'count' => $totalRooms,
                'summary' => "{$availableRooms} disponíveis · {$occupiedRooms} ocupados · {$reservedRooms} reservados · {$maintenanceOrCleaningRooms} limpeza/manut.",
                'amount' => null,
                'url' => route('admin.rooms.report', $periodParams),
            ],
            [
                'module' => 'Tipos de Quarto',
                'title' => 'Relatório de Tipos de Quarto (PDF)',
                'desc' => 'Resumo de categorias, capacidades e tarifas diárias base.',
                'count' => $totalRoomTypes,
                'summary' => "{$activeRoomTypes} activos · ".($totalRoomTypes - $activeRoomTypes).' inactivos',
                'amount' => null,
                'url' => route('admin.room-types.report', $periodParams),
            ],
            [
                'module' => 'Reservas',
                'title' => 'Relatório de Reservas (PDF)',
                'desc' => 'Reservas registadas, estadias, noites e montantes previstos.',
                'count' => $totalReservations,
                'summary' => "{$activeReservationsCount} activas · {$completedReservationsCount} concluídas · {$cancelledReservationsCount} canceladas",
                'amount' => $reservationsAmount,
                'url' => route('admin.reservations.report', $periodParams),
            ],
            [
                'module' => 'Check-in / Check-out',
                'title' => 'Relatório de Check-in / Check-out (PDF)',
                'desc' => 'Chegadas, partidas e hóspedes actualmente em estadia na recepção.',
                'count' => $todayMovements['arrivals']->count() + $todayMovements['departures']->count() + $todayMovements['inHouse']->count(),
                'summary' => "{$todayMovements['arrivals']->count()} chegadas · {$todayMovements['departures']->count()} partidas · {$todayMovements['inHouse']->count()} em estadia",
                'amount' => null,
                'url' => route('admin.checkin.report'),
            ],
            [
                'module' => 'Serviços',
                'title' => 'Relatório de Serviços (PDF)',
                'desc' => 'Catálogo de serviços adicionais, categorias e tarifas unitárias.',
                'count' => $totalServices,
                'summary' => "{$activeServices} activos · ".($totalServices - $activeServices).' inactivos',
                'amount' => null,
                'url' => route('admin.services.report', $periodParams),
            ],
            [
                'module' => 'Consumos',
                'title' => 'Relatório de Consumos (PDF)',
                'desc' => 'Consumos lançados nas contas das reservas e valores apurados.',
                'count' => $totalConsumptions,
                'summary' => "{$totalConsumptions} lançamentos registados no período",
                'amount' => $consumptionsAmount,
                'url' => route('admin.consumptions.report', $periodParams),
            ],
            [
                'module' => 'Hóspedes & Clientes',
                'title' => 'Relatório de Hóspedes & Clientes (PDF)',
                'desc' => 'Particulares e empresas, NIF, documentos e nacionalidade.',
                'count' => $totalGuests,
                'summary' => "{$individualGuests} particulares · {$corporateGuests} empresariais",
                'amount' => null,
                'url' => route('admin.guests.report', $periodParams),
            ],
            [
                'module' => 'Funcionários',
                'title' => 'Relatório de Funcionários (PDF)',
                'desc' => 'Equipa por código, cargo, data de admissão e estado.',
                'count' => $totalEmployees,
                'summary' => "{$activeEmployees} activos · ".($totalEmployees - $activeEmployees).' inactivos',
                'amount' => null,
                'url' => route('admin.employees.report', $periodParams),
            ],
            [
                'module' => 'Pagamentos & Facturas',
                'title' => 'Relatório de Pagamentos (PDF)',
                'desc' => 'Movimentos recebidos discriminados por método de pagamento.',
                'count' => $totalPayments,
                'summary' => "{$paidPayments->count()} liquidados · ".($totalPayments - $paidPayments->count()).' outros estados',
                'amount' => $totalReceived,
                'url' => route('admin.payments.report', $periodParams),
            ],
            [
                'module' => 'Contas de Acesso',
                'title' => 'Relatório de Contas de Acesso (PDF)',
                'desc' => 'Utilizadores registados, associação a funcionários e estado de acesso.',
                'count' => $totalUsers,
                'summary' => "{$activeUsers} activas · ".($totalUsers - $activeUsers).' inactivas',
                'amount' => null,
                'url' => route('admin.users.report'),
            ],
        ];

        return [
            'filters' => $filters,
            'periodParams' => $periodParams,
            'balance' => [
                'occupancyRate' => $occupancyRate,
                'occupiedRooms' => $occupiedRooms,
                'activeRooms' => $activeRooms,
                'totalReservations' => $totalReservations,
                'reservationsAmount' => $reservationsAmount,
                'consumptionsAmount' => $consumptionsAmount,
                'totalExpectedRevenue' => $totalExpectedRevenue,
                'totalReceived' => $totalReceived,
                'pendingBalance' => $pendingBalance,
                'collectionRate' => $collectionRate,
            ],
            'paymentsByMethod' => $paymentsByMethod,
            'moduleSummaries' => $moduleSummaries,
        ];
    }
}
