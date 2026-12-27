<?php

namespace App\Http\Controllers\Admin;

<<<<<<< HEAD
use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\Consumption;
use App\Models\Reservation;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Gere o catálogo de serviços adicionais do hotel (restaurante, spa, transfer, etc.)
 * e apresenta o resumo dos consumos recentes lançados nas reservas.
 */
class ServiceController extends Controller
{
    /**
     * Lista o catálogo de serviços (com pesquisa/filtros) e os consumos registados.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'active' => ['nullable', 'boolean'],
        ]);

        $filters['search'] = trim($filters['search'] ?? '');
        $filters['category'] = trim($filters['category'] ?? '');

        $services = Service::query()
            ->withCount('consumptions')
            ->when($filters['search'] !== '', function (Builder $query) use ($filters): void {
                $search = $filters['search'];
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('service_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] !== '', fn (Builder $query) => $query->where('category', $filters['category']))
            ->when(isset($filters['active']) && $filters['active'] !== '', fn (Builder $query) => $query->where('active', (bool) $filters['active']))
            ->orderBy('name')
            ->paginate(10, ['*'], 'services_page')
            ->withQueryString();

        // Carrega os consumos recentes com suas relações para evitar consultas N+1 na tabela.
        $consumptions = Consumption::query()
            ->with(['reservation.guest', 'reservationRoom.room', 'service'])
            ->latest('consumed_at')
            ->paginate(10, ['*'], 'consumptions_page')
            ->withQueryString();

        // Reservas elegíveis para lançar novos consumos (exclui canceladas e no-show).
        $activeReservationsCount = Reservation::query()
            ->whereIn('status', ReservationStatus::activeValues())
            ->count();

        return view('admin.services.list.index', [
            'services' => $services,
            'consumptions' => $consumptions,
            'categories' => Service::query()->distinct()->orderBy('category')->pluck('category'),
            'filters' => $filters,
            'totalConsumptionsAmount' => (float) Consumption::query()->selectRaw('COALESCE(SUM(quantity * unit_price), 0) as total')->value('total'),
            'activeReservationsCount' => $activeReservationsCount,
        ]);
    }

    /**
     * Exibe o formulário de criação de um novo serviço.
     */
    public function create(): View
    {
        return view('admin.services.create.index', [
            'suggestedCategories' => ['Restauração', 'Transporte', 'Bem-estar', 'Governança', 'Minibar', 'Eventos'],
        ]);
    }

    /**
     * Grava um novo serviço no catálogo.
     * O código automático (SRV-001) é gerado pelo evento created() no model Service.
     */
    public function store(StoreServiceRequest $request): RedirectResponse
    {
        try {
            Service::query()->create($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao cadastrar o serviço.');
=======
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('services', 'name')],
            'category' => ['required', 'string', 'max:100'],
            'unit_price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
        ], [
            'name.required' => 'O nome do serviço é obrigatório.',
            'name.unique' => 'Já existe um serviço com este nome.',
            'category.required' => 'A categoria do serviço é obrigatória.',
            'unit_price.required' => 'O preço do serviço é obrigatório.',
            'unit_price.numeric' => 'O preço do serviço deve ser numérico.',
            'unit_price.decimal' => 'O preço do serviço pode ter no máximo duas casas decimais.',
            'unit_price.min' => 'O preço do serviço não pode ser negativo.',
            'unit_price.max' => 'O preço do serviço excede o limite permitido.',
        ]);
        $validated['active'] = true;

        try {
            Service::query()->create($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Erro ao registar o serviço.');
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935
        }

        return redirect()
            ->route('admin.services.index')
<<<<<<< HEAD
            ->with('success', 'Serviço cadastrado com sucesso.');
    }

    /**
     * Exibe os detalhes do serviço e o histórico dos seus consumos.
     */
    public function show(Service $service): View
    {
        $service->load([
            'consumptions' => fn ($query) => $query
                ->with(['reservation.guest', 'reservationRoom.room'])
                ->latest('consumed_at')
                ->limit(20),
        ]);

        return view('admin.services.details.index', [
            'service' => $service,
            'totalRevenue' => (float) $service->consumptions()->selectRaw('COALESCE(SUM(quantity * unit_price), 0) as total')->value('total'),
            'totalQuantity' => (int) $service->consumptions()->sum('quantity'),
        ]);
    }

    /**
     * Exibe o formulário de edição do serviço.
     */
    public function edit(Service $service): View
    {
        return view('admin.services.edit.index', [
            'service' => $service,
            'suggestedCategories' => ['Restauração', 'Transporte', 'Bem-estar', 'Governança', 'Minibar', 'Eventos'],
        ]);
    }

    /**
     * Atualiza os dados do serviço.
     * Alterar o preço aqui NÃO afeta consumos já registados (graças ao snapshot unit_price).
     */
    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        try {
            $service->update($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao actualizar o serviço.');
        }

        return redirect()
            ->route('admin.services.show', $service)
            ->with('success', 'Serviço actualizado com sucesso.');
    }

    /**
     * Ativa ou desativa um serviço sem apagar o seu histórico.
     */
    public function toggleStatus(Service $service): RedirectResponse
    {
        $service->update(['active' => ! $service->active]);

        $message = $service->active
            ? 'Serviço activado com sucesso.'
            : 'Serviço desactivado com sucesso.';

        return redirect()
            ->route('admin.services.index')
            ->with('success', $message);
    }

    /**
     * Remove um serviço apenas se não possuir consumos associados (integridade histórica).
     */
    public function destroy(Service $service): RedirectResponse
    {
        if ($service->consumptions()->exists()) {
            return back()->with('error', 'Não é possível eliminar um serviço que já possui consumos registados.');
        }

        try {
            $service->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'Erro ao eliminar o serviço.');
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Serviço eliminado com sucesso.');
    }

    /**
     * Exporta o catálogo de serviços em PDF (DomPDF) com o layout padrão do SGH.
     */
    public function report(Request $request): Response
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:100'],
            'active' => ['nullable', 'boolean'],
        ]);

        $services = Service::query()
            ->withCount('consumptions')
            ->when($filters['category'] ?? null, fn (Builder $query, string $category) => $query->where('category', $category))
            ->when(isset($filters['active']) && $filters['active'] !== '', fn (Builder $query) => $query->where('active', (bool) $filters['active']))
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return Pdf::loadView('admin.services.report.index', [
            'services' => $services,
            'filters' => $filters,
            'generatedAt' => now(),
            'totalServices' => $services->count(),
            'activeServices' => $services->where('active', true)->count(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-servicos.pdf');
=======
            ->with('success', 'Serviço registado com sucesso.');
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935
    }
}
