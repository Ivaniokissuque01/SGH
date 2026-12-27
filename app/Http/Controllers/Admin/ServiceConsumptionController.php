<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\ServiceConsumption;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceConsumptionController extends Controller
{
    public function index(): View
    {
        return view('admin.services.list.index', [
            'guests' => Guest::query()->orderBy('name')->get(),
            'reservations' => Reservation::query()->with('guest')->orderByDesc('id')->get(),
            'services' => Service::query()->orderBy('name')->get(),
            'consumptions' => ServiceConsumption::query()
                ->with(['reservation.guest', 'service'])
                ->orderByDesc('consumed_at')
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.service-consumptions.create.index', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->serviceConsumptionRules(), $this->validationMessages());

        try {
            ServiceConsumption::query()->create($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar o registo do consumo.');
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Consumo de serviço registado com sucesso.');
    }

    public function show(ServiceConsumption $serviceConsumption): View
    {
        $serviceConsumption->load(['reservation.guest', 'service']);

        return view('admin.service-consumptions.details.index', compact('serviceConsumption'));
    }

    public function edit(ServiceConsumption $serviceConsumption): View
    {
        return view('admin.service-consumptions.edit.index', [
            ...$this->formData(),
            'serviceConsumption' => $serviceConsumption,
        ]);
    }

    public function update(Request $request, ServiceConsumption $serviceConsumption): RedirectResponse
    {
        $validated = $request->validate($this->serviceConsumptionRules(), $this->validationMessages());

        try {
            $serviceConsumption->update($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a actualização do consumo.');
        }

        return redirect()
            ->route('admin.service-consumptions.show', $serviceConsumption)
            ->with('success', 'Consumo actualizado com sucesso.');
    }

    public function destroy(ServiceConsumption $serviceConsumption): RedirectResponse
    {
        try {
            $serviceConsumption->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'Erro ao eliminar o consumo.');
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Consumo eliminado com sucesso.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(): array
    {
        return [
            'reservations' => Reservation::query()->with('guest')->orderByDesc('id')->get(),
            'services' => Service::query()->orderBy('name')->get(),
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function serviceConsumptionRules(): array
    {
        return [
            'reservation_id' => ['required', 'integer', 'exists:reservations,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'unit_price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
            'consumed_at' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'reservation_id.required' => 'A reserva é obrigatória.',
            'reservation_id.exists' => 'A reserva seleccionada não existe.',
            'service_id.required' => 'O serviço é obrigatório.',
            'service_id.exists' => 'O serviço seleccionado não existe.',
            'quantity.required' => 'A quantidade é obrigatória.',
            'quantity.integer' => 'A quantidade deve ser um número inteiro.',
            'quantity.min' => 'A quantidade deve ser pelo menos 1.',
            'quantity.max' => 'A quantidade excede o limite permitido.',
            'unit_price.required' => 'O preço unitário aplicado é obrigatório.',
            'unit_price.numeric' => 'O preço unitário deve ser numérico.',
            'unit_price.decimal' => 'O preço unitário pode ter no máximo duas casas decimais.',
            'unit_price.min' => 'O preço unitário não pode ser negativo.',
            'unit_price.max' => 'O preço unitário excede o limite permitido.',
            'consumed_at.required' => 'A data e hora do consumo são obrigatórias.',
            'consumed_at.date' => 'A data e hora do consumo são inválidas.',
        ];
    }
}
