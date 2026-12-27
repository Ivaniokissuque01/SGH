<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePaymentMethodRequest;
use App\Http\Requests\Admin\UpdatePaymentMethodRequest;
use App\Models\PaymentMethod;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
        ]);

        $filters['search'] = trim($filters['search'] ?? '');

        return view('admin.payment-methods.list.index', [
            'paymentMethods' => $this->filteredPaymentMethods($filters)
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.payment-methods.create.index');
    }

    public function store(StorePaymentMethodRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['active'] = (bool) $validated['active'];
        $validated['requires_reference'] = (bool) ($validated['requires_reference'] ?? false);

        try {
            PaymentMethod::query()->create($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.payment-methods.index')
            ->with('success', 'Método de pagamento cadastrado com sucesso.');
    }

    public function show(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.details.index', compact('paymentMethod'));
    }

    public function edit(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.edit.index', compact('paymentMethod'));
    }

    public function update(UpdatePaymentMethodRequest $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $validated = $request->validated();
        $validated['active'] = (bool) $validated['active'];
        $validated['requires_reference'] = (bool) ($validated['requires_reference'] ?? false);

        try {
            $paymentMethod->update($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.payment-methods.show', $paymentMethod)
            ->with('success', 'Método de pagamento actualizado com sucesso.');
    }

    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->payments()->exists()) {
            return back()->with('error', 'Não é possível eliminar um método de pagamento com pagamentos associados.');
        }

        try {
            $paymentMethod->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.payment-methods.index')
            ->with('success', 'Método de pagamento eliminado com sucesso.');
    }

    public function toggleStatus(PaymentMethod $paymentMethod): RedirectResponse
    {
        try {
            $paymentMethod->update(['active' => ! $paymentMethod->active]);
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'Erro ao processar a operação.');
        }

        $message = $paymentMethod->active
            ? 'Método de pagamento activado com sucesso.'
            : 'Método de pagamento desactivado com sucesso.';

        return redirect()
            ->route('admin.payment-methods.index')
            ->with('success', $message);
    }

    public function report(Request $request): Response
    {
        $filters = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $paymentMethods = $this->filteredPaymentMethods($filters)
            ->orderBy('name')
            ->get();

        return Pdf::loadView('admin.payment-methods.report.index', [
            'paymentMethods' => $paymentMethods,
            'filters' => $filters,
            'generatedAt' => now(),
            'totalPaymentMethods' => $paymentMethods->count(),
            'activePaymentMethods' => $paymentMethods->where('active', true)->count(),
            'inactivePaymentMethods' => $paymentMethods->where('active', false)->count(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-metodos-pagamento.pdf');
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function filteredPaymentMethods(array $filters): Builder
    {
        $search = trim($filters['search'] ?? '');
        $name = trim($filters['name'] ?? '');
        $active = $filters['active'] ?? null;

        return PaymentMethod::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($name !== '', function (Builder $query) use ($name): void {
                $query->where('name', 'like', "%{$name}%");
            })
            ->when($active !== null, function (Builder $query) use ($active): void {
                $query->where('active', (bool) $active);
            })
            ->when($filters['start_date'] ?? null, function (Builder $query, string $startDate): void {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($filters['end_date'] ?? null, function (Builder $query, string $endDate): void {
                $query->whereDate('created_at', '<=', $endDate);
            });
    }
}
