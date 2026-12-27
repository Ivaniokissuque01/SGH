<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Valida o lançamento de um consumo na conta de uma reserva (e opcionalmente num quarto específico).
 */
class StoreConsumptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reservation_id' => ['required', 'integer', 'exists:reservations,id'],
            // Opcional: usado quando o consumo pertence a um quarto específico numa reserva de grupo.
            'reservation_room_id' => ['nullable', 'integer', 'exists:reservation_rooms,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'consumed_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reservation_id.required' => 'Seleccione a reserva onde será lançado o consumo.',
            'reservation_id.exists' => 'A reserva seleccionada não existe.',
            'reservation_room_id.exists' => 'O quarto seleccionado para a reserva é inválido.',
            'service_id.required' => 'Seleccione o serviço consumido.',
            'service_id.exists' => 'O serviço seleccionado é inválido.',
            'quantity.required' => 'Informe a quantidade consumida.',
            'quantity.min' => 'A quantidade deve ser pelo menos 1.',
            'consumed_at.date' => 'A data/hora do consumo é inválida.',
        ];
    }
}
