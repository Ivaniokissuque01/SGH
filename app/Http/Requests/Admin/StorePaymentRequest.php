<?php

namespace App\Http\Requests\Admin;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('payments.manage') ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reservation_id' => ['required', 'integer', 'exists:reservations,id'],
            'payment_method' => ['required', 'string', Rule::in(PaymentMethod::values())],
            'amount' => ['required', 'numeric', 'gt:0'],
            'reference' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['reservation_id', 'payment_method', 'amount'])) {
                    return;
                }

                $reservation = Reservation::query()
                    ->withSum([
                        'payments as paid_amount' => fn ($query) => $query->where('status', PaymentStatus::Paid->value),
                    ], 'amount')
                    ->find($this->integer('reservation_id'));

                if ($reservation === null || ! in_array($reservation->status->value, ReservationStatus::activeValues(), true)) {
                    $validator->errors()->add('reservation_id', 'Seleccione uma reserva activa para registar o pagamento.');
                } elseif ((float) $this->input('amount') > max(0, (float) $reservation->total_amount - (float) ($reservation->paid_amount ?? 0))) {
                    $validator->errors()->add('amount', 'O montante não pode exceder o saldo pendente da reserva.');
                }

                $paymentMethod = PaymentMethod::tryFrom((string) $this->input('payment_method'));

                if ($paymentMethod !== null && $paymentMethod->requiresReference() && ! $this->filled('reference')) {
                    $validator->errors()->add('reference', 'Este método de pagamento exige uma referência.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reservation_id.required' => 'Seleccione a reserva a liquidar.',
            'reservation_id.exists' => 'A reserva seleccionada não existe.',
            'payment_method.required' => 'Seleccione o método de pagamento.',
            'payment_method.in' => 'O método de pagamento seleccionado é inválido.',
            'amount.required' => 'Introduza o montante recebido.',
            'amount.numeric' => 'O montante deve ser numérico.',
            'amount.gt' => 'O montante deve ser superior a zero.',
        ];
    }
}
