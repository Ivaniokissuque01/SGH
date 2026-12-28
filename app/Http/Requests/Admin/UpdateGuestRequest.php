<?php

namespace App\Http\Requests\Admin;

use App\Enums\DocumentType;
use App\Enums\EntityStatus;
use App\Enums\GuestType;
use App\Models\Guest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGuestRequest extends FormRequest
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
        /** @var Guest $guest */
        $guest = $this->route('guest');
        $isCorporate = $this->input('type', $guest->type->value) === GuestType::Corporate->value;

        return [
            'type' => ['required', Rule::in(GuestType::values())],
            'name' => ['required', 'string', 'max:255'],
            'company_name' => [$isCorporate ? 'required' : 'nullable', 'string', 'max:255'],
            'tax_id' => [$isCorporate ? 'required' : 'nullable', 'string', 'max:50'],
            'document_type' => ['nullable', 'string', 'max:50', Rule::in(DocumentType::values())],
            'document_number' => ['nullable', 'string', 'max:100', Rule::unique('guests', 'document_number')->ignore($guest)],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('guests', 'email')->ignore($guest)],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(EntityStatus::values())],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        /** @var Guest|null $guest */
        $guest = $this->route('guest');

        $this->merge([
            'type' => $this->input('type', $guest?->type?->value ?? GuestType::Individual->value),
            'status' => $this->input('status', $guest?->status?->value ?? EntityStatus::Active->value),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Seleccione o tipo de registo.',
            'type.in' => 'O tipo de registo seleccionado é inválido.',
            'name.required' => 'O nome completo do hóspede é obrigatório.',
            'company_name.required' => 'O nome da empresa é obrigatório para clientes empresariais.',
            'tax_id.required' => 'O NIF é obrigatório para clientes empresariais.',
            'document_type.in' => 'O tipo de documento seleccionado é inválido.',
            'document_number.unique' => 'Já existe um hóspede registado com este documento.',
            'phone.required' => 'O telefone é obrigatório.',
            'email.email' => 'Indique um endereço de e-mail válido.',
            'email.unique' => 'Já existe um hóspede registado com este e-mail.',
            'birth_date.date' => 'A data de nascimento é inválida.',
            'birth_date.before_or_equal' => 'A data de nascimento não pode ser futura.',
            'status.in' => 'O estado seleccionado é inválido.',
        ];
    }
}
