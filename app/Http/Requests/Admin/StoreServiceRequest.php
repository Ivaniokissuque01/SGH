<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Valida o cadastro de um novo serviço no catálogo do hotel
 * (ex.: restaurante, spa, transfer, lavandaria).
 */
class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Enquanto a autenticação está desativada (Fase 6), o acesso permanece liberado.
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:services,name'],
            'category' => ['required', 'string', 'max:100'],
            'unit_price' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'is_taxable' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * Garante valores booleanos explícitos mesmo quando checkboxes HTML não são enviados.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_taxable' => $this->boolean('is_taxable'),
            'active' => $this->boolean('active', true),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome do serviço é obrigatório.',
            'name.unique' => 'Já existe um serviço registado com este nome.',
            'category.required' => 'A categoria do serviço é obrigatória.',
            'unit_price.required' => 'O preço unitário é obrigatório.',
            'unit_price.numeric' => 'O preço unitário deve ser um valor numérico.',
            'unit_price.gt' => 'O preço unitário deve ser superior a zero.',
        ];
    }
}
