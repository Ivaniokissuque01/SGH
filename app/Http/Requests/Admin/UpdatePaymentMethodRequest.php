<?php

namespace App\Http\Requests\Admin;

use App\Models\PaymentMethod;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePaymentMethodRequest extends FormRequest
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
        /** @var PaymentMethod $paymentMethod */
        $paymentMethod = $this->route('paymentMethod');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('payment_methods', 'name')->ignore($paymentMethod)],
            'code' => ['nullable', 'string', 'max:50', Rule::unique('payment_methods', 'code')->ignore($paymentMethod)],
            'requires_reference' => ['nullable', 'boolean'],
            'active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome do método de pagamento é obrigatório.',
            'name.unique' => 'Já existe um método de pagamento com este nome.',
            'code.unique' => 'Já existe um método de pagamento com este código.',
            'active.required' => 'O estado é obrigatório.',
            'active.boolean' => 'O estado seleccionado é inválido.',
        ];
    }
}
