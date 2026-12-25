<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    /**
     * Display payment methods with optional search and status filter.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
        ], $this->validationMessages());

        $filters['search'] = trim($filters['search'] ?? '');

        return view('admin.payment-methods.list.index', [
            'paymentMethods' => $this->filteredPaymentMethods($filters)
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
        ]);
    }

    /**
     * Show the payment method registration form.
     */
    public function create(): View
    {
        return view('admin.payment-methods.create.index');
    }

    /**
     * Store a newly registered payment method.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->paymentMethodRules(), $this->validationMessages());
        $validated['active'] = (bool) $validated['active'];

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

    /**
     * Display a payment method's details.
     */
    public function show(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.details.index', compact('paymentMethod'));
    }

    /**
     * Show the payment method edit form.
     */
    public function edit(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment-methods.edit.index', compact('paymentMethod'));
    }

    /**
     * Update a payment method.
     */
    public function update(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $validated = $request->validate(
            $this->paymentMethodRules($paymentMethod),
            $this->validationMessages(),
        );
        $validated['active'] = (bool) $validated['active'];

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

    /**
     * Delete a payment method.
     */
    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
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

    /**
     * Activate or deactivate a payment method.
     */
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

    /**
     * Display a filtered payment method report.
     */
    public function report(Request $request): View
    {
        $filters = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
        ], $this->validationMessages());

        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;

        if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
            throw ValidationException::withMessages([
                'end_date' => 'A data final deve ser igual ou posterior à data inicial.',
            ]);
        }

        $paymentMethods = $this->filteredPaymentMethods($filters)
            ->orderBy('name')
            ->get();

        return view('admin.payment-methods.report.index', [
            'paymentMethods' => $paymentMethods,
            'filters' => $filters,
            'generatedAt' => now(),
            'totalPaymentMethods' => $paymentMethods->count(),
            'activePaymentMethods' => $paymentMethods->where('active', true)->count(),
            'inactivePaymentMethods' => $paymentMethods->where('active', false)->count(),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function paymentMethodRules(?PaymentMethod $paymentMethod = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('payment_methods', 'name')->ignore($paymentMethod),
            ],
            'active' => ['required', 'boolean'],
        ];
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

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'name.required' => 'O nome do método de pagamento é obrigatório.',
            'name.string' => 'O nome do método de pagamento deve ser um texto.',
            'name.max' => 'O nome do método de pagamento não pode exceder 255 caracteres.',
            'name.unique' => 'Já existe um método de pagamento com este nome.',
            'active.required' => 'O estado é obrigatório.',
            'active.boolean' => 'O estado seleccionado é inválido.',
            'search.string' => 'A pesquisa deve ser um texto.',
            'search.max' => 'A pesquisa não pode exceder 255 caracteres.',
            'start_date.date_format' => 'A data inicial é inválida.',
            'end_date.date_format' => 'A data final é inválida.',
        ];
    }
}
