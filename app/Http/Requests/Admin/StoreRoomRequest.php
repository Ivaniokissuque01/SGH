<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRoomRequest extends FormRequest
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
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'room_number' => ['required', 'string', 'max:50', 'unique:rooms,room_number'],
            'floor' => ['required', 'integer', 'min:0', 'max:65535'],
            'price_per_night_override' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'room_type_id.required' => 'Seleccione o tipo de quarto.',
            'room_type_id.exists' => 'O tipo de quarto seleccionado é inválido.',
            'room_number.required' => 'O número do quarto é obrigatório.',
            'room_number.unique' => 'Já existe um quarto com este número.',
            'floor.required' => 'O piso é obrigatório.',
            'capacity.required' => 'A capacidade é obrigatória.',
            'price_per_night_override.numeric' => 'A tarifa personalizada deve ser numérica.',
            'image.image' => 'O ficheiro deve ser uma imagem válida.',
            'image.mimes' => 'A imagem deve estar no formato JPG, PNG ou WEBP.',
            'image.max' => 'A imagem não pode exceder 5 MB.',
        ];
    }
}
