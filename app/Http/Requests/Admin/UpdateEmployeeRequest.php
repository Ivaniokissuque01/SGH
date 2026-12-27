<?php

namespace App\Http\Requests\Admin;

use App\Enums\EntityStatus;
use App\Models\Employee;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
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
        /** @var Employee $employee */
        $employee = $this->route('employee');

        return [
            'name' => ['required', 'string', 'max:255'],
            'role_title' => ['nullable', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'admission_date' => ['required', 'date'],
            'status' => ['required', Rule::in(EntityStatus::values())],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome completo é obrigatório.',
            'phone.required' => 'O telefone é obrigatório.',
            'email.email' => 'Indique um endereço de e-mail válido.',
            'email.unique' => 'Já existe um funcionário com este e-mail.',
            'admission_date.required' => 'A data de admissão é obrigatória.',
            'admission_date.date' => 'A data de admissão é inválida.',
            'status.in' => 'O estado seleccionado é inválido.',
            'image.image' => 'O ficheiro deve ser uma imagem válida.',
            'image.mimes' => 'A imagem deve estar no formato JPG, PNG ou WEBP.',
            'image.max' => 'A imagem não pode exceder 2 MB.',
        ];
    }
}
