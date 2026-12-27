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
            ->with('success', 'Consumo de serviÃ§o registado com sucesso.');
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
                ->with('error', 'Erro ao processar a actualizaÃ§Ã£o do consumo.');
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
            'guests' => Guest::query()->orderBy('name')->get(),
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
            'unit_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'consumed_at' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'reservation_id.required' => 'A reserva Ã© obrigatÃ³ria.',
            'reservation_id.exists' => 'A reserva seleccionada nÃ£o existe.',
            'service_id.required' => 'O serviÃ§o Ã© obrigatÃ³rio.',
            'service_id.exists' => 'O serviÃ§o seleccionado nÃ£o existe.',
            'quantity.required' => 'A quantidade Ã© obrigatÃ³ria.',
            'quantity.integer' => 'A quantidade deve ser um nÃºmero inteiro.',
            'quantity.min' => 'A quantidade deve ser pelo menos 1.',
            'quantity.max' => 'A quantidade excede o limite permitido.',
            'unit_price.required' => 'O preÃ§o unitÃ¡rio aplicado Ã© obrigatÃ³rio.',
            'unit_price.numeric' => 'O preÃ§o unitÃ¡rio deve ser numÃ©rico.',
            'unit_price.min' => 'O preÃ§o unitÃ¡rio nÃ£o pode ser negativo.',
            'unit_price.max' => 'O preÃ§o unitÃ¡rio excede o limite permitido.',
            'consumed_at.required' => 'A data e hora do consumo sÃ£o obrigatÃ³rias.',
            'consumed_at.date' => 'A data e hora do consumo sÃ£o invÃ¡lidas.',
        ];
    }
}
