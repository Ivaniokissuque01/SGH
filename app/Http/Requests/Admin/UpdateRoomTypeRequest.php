<?php

namespace App\Http\Requests\Admin;

use App\Models\RoomType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomTypeRequest extends FormRequest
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
        /** @var RoomType $roomType */
        $roomType = $this->route('roomType');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('room_types', 'name')->ignore($roomType)],
            'description' => ['nullable', 'string', 'max:5000'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price_per_night' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'feature_ids' => ['nullable', 'array', 'max:20'],
            'feature_ids.*' => ['integer', 'distinct', 'exists:features,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome do tipo de quarto é obrigatório.',
            'name.string' => 'O nome do tipo de quarto deve ser um texto.',
            'name.max' => 'O nome do tipo de quarto não pode exceder 255 caracteres.',
            'name.unique' => 'Já existe um tipo de quarto com este nome.',
            'description.string' => 'A descrição deve ser um texto.',
            'description.max' => 'A descrição não pode exceder 5000 caracteres.',
            'capacity.required' => 'A capacidade máxima é obrigatória.',
            'capacity.integer' => 'A capacidade máxima deve ser um número inteiro.',
            'capacity.min' => 'A capacidade máxima deve ser pelo menos 1.',
            'price_per_night.required' => 'O preço por noite é obrigatório.',
            'price_per_night.numeric' => 'O preço por noite deve ser numérico.',
            'price_per_night.gt' => 'O preço por noite deve ser superior a zero.',
            'price_per_night.max' => 'O preço por noite excede o valor permitido.',
            'feature_ids.array' => 'Seleccione características válidas.',
            'feature_ids.max' => 'Seleccione no máximo 20 características.',
            'feature_ids.*.integer' => 'Uma das características seleccionadas é inválida.',
            'feature_ids.*.distinct' => 'Não repita características.',
            'feature_ids.*.exists' => 'Uma das características seleccionadas é inválida.',
            'image.image' => 'O ficheiro deve ser uma imagem válida.',
            'image.mimes' => 'A imagem deve estar no formato JPG, PNG ou WEBP.',
            'image.max' => 'A imagem não pode exceder 2 MB.',
            'status.required' => 'O estado é obrigatório.',
            'status.boolean' => 'O estado seleccionado é inválido.',
        ];
    }
}
