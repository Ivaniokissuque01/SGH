<?php

namespace App\Http\Requests\Admin;

use App\Models\Profile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
        /** @var Profile $profile */
        $profile = $this->route('profile');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('profiles', 'name')->ignore($profile)],
            'description' => ['nullable', 'string', 'max:5000'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome do perfil é obrigatório.',
            'name.unique' => 'Já existe um perfil com este nome.',
            'description.max' => 'A descrição não pode exceder 5000 caracteres.',
            'permissions.*.exists' => 'Uma das permissões seleccionadas é inválida.',
        ];
    }
}
