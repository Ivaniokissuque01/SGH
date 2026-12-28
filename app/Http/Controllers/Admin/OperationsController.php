<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EntityStatus;
use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Models\Consumption;
use App\Models\Employee;
use App\Models\Guest;
use App\Models\PaymentMethod;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\Setting;
use App\Services\ReservationScheduleService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controla as vistas operacionais e os resumos administrativos.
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
            'guests' => Guest::query()
                ->where('status', EntityStatus::Active->value)
                ->orderBy('name')
                ->get(),
            'rooms' => Room::query()
                ->with('roomType')
                ->where('status', RoomStatus::Available->value)
                ->orderBy('room_number')
                ->get(),
            'paymentMethods' => PaymentMethod::query()
                ->where('active', true)
                ->orderBy('name')
                ->get(),
            'statuses' => ReservationStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function checkin(ReservationScheduleService $reservationSchedule): View
    {
        return view('admin.checkin.list.index', $reservationSchedule->forToday());
    }

    /**
     * Agrega contagens reais da base de dados para o Centro de Relatórios.
     */
    public function reports(): View
    {
        return view('admin.reports.list.index', [
            'counts' => [
                'rooms' => Room::query()->count(),
                'roomTypes' => RoomType::query()->count(),
                'guests' => Guest::query()->count(),
                'employees' => Employee::query()->count(),
                'services' => Service::query()->count(),
                'consumptions' => Consumption::query()->count(),
                'paymentMethods' => PaymentMethod::query()->count(),
            ],
        ]);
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
}
