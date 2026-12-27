<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreConsumptionRequest;
use App\Models\Consumption;
use App\Models\Reservation;
use App\Models\Service;
use App\Services\ConsumptionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Gere o lançamento, listagem, remoção e relatório PDF dos consumos
 * associados às reservas (e opcionalmente a um quarto específico).
 */
class ConsumptionController extends Controller
{
    public function __construct(
        private readonly ConsumptionService $consumptionService,
    ) {}

    /**
     * Lista todos os consumos com filtros por reserva, serviço e intervalo de datas.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $consumptions = $this->filteredConsumptions($filters)
            ->latest('consumed_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.consumptions.list.index', [
            'consumptions' => $consumptions,
            'services' => Service::query()->orderBy('name')->get(),
            'filters' => $filters,
            'totalAmount' => (float) $this->filteredConsumptions($filters)->selectRaw('COALESCE(SUM(quantity * unit_price), 0) as total')->value('total'),
        ]);
    }

    /**
     * Exibe o formulário para lançar um novo consumo numa reserva.
     */
    public function create(Request $request): View
    {
        // Apenas reservas ativas (pendente, confirmada ou em estadia) podem receber novos consumos.
        $reservations = Reservation::query()
            ->with(['guest', 'reservationRooms.room'])
            ->whereIn('status', ReservationStatus::activeValues())
            ->orderByDesc('created_at')
            ->get();

        return view('admin.consumptions.create.index', [
            'reservations' => $reservations,
            'services' => Service::query()->where('active', true)->orderBy('name')->get(),
            'selectedReservationId' => $request->query('reservation_id'),
        ]);
    }

    /**
     * Delega a validação de negócio, snapshot de preço, recálculo de totais e auditoria ao ConsumptionService.
     */
    public function store(StoreConsumptionRequest $request): RedirectResponse
    {
        $this->consumptionService->record($request->validated(), $request->ip());

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Consumo registado na conta da reserva com sucesso.');
    }

    /**
     * Remove um consumo e recalcula automaticamente os totais da reserva associada.
     */
    public function destroy(Request $request, Consumption $consumption): RedirectResponse
    {
        $this->consumptionService->delete($consumption, $request->ip());

        return back()->with('success', 'Consumo removido e total da reserva actualizado.');
    }

    /**
     * Gera o relatório PDF de consumos filtrados (DomPDF).
     */
    public function report(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $consumptions = $this->filteredConsumptions($filters)
            ->orderBy('consumed_at')
            ->get();

        return Pdf::loadView('admin.consumptions.report.index', [
            'consumptions' => $consumptions,
            'filters' => $filters,
            'generatedAt' => now(),
            'totalQuantity' => (int) $consumptions->sum('quantity'),
            'totalAmount' => (float) $consumptions->sum(fn (Consumption $item): float => $item->quantity * (float) $item->unit_price),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-consumos.pdf');
    }

    /**
     * Constrói a query reutilizável de consumos com eager loading para listagem e relatório.
     *
     * @param  array<string, mixed>  $filters
     */
    private function filteredConsumptions(array $filters): Builder
    {
        $search = trim($filters['search'] ?? '');

        return Consumption::query()
            ->with(['reservation.guest', 'reservationRoom.room', 'service'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('reservation', fn (Builder $q) => $q->where('reservation_code', 'like', "%{$search}%"))
                        ->orWhereHas('reservation.guest', fn (Builder $q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('service', fn (Builder $q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['service_id'] ?? null, fn (Builder $query, int|string $serviceId) => $query->where('service_id', $serviceId))
            ->when($filters['start_date'] ?? null, fn (Builder $query, string $startDate) => $query->whereDate('consumed_at', '>=', $startDate))
            ->when($filters['end_date'] ?? null, fn (Builder $query, string $endDate) => $query->whereDate('consumed_at', '<=', $endDate));
    }
}
