<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePaymentRequest;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'payment_method_id' => ['nullable', 'integer', 'exists:payment_methods,id'],
        ]);

        return view('admin.payments.list.index', [
            'payments' => Payment::query()
                ->with(['reservation.guest', 'invoice', 'paymentMethod'])
                ->when($filters['payment_method_id'] ?? null, fn (Builder $query, int|string $paymentMethodId) => $query
                    ->where('payment_method_id', $paymentMethodId))
                ->orderByDesc('paid_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
            'paymentMethods' => PaymentMethod::query()->where('active', true)->orderBy('name')->get(),
            'reservations' => Reservation::query()
                ->with('guest')
                ->withSum([
                    'payments as paid_amount' => fn (Builder $query) => $query->where('status', PaymentStatus::Paid->value),
                ], 'amount')
                ->whereIn('status', ReservationStatus::activeValues())
                ->orderByDesc('check_in_date')
                ->orderByDesc('id')
                ->get(),
            'filters' => $filters,
        ]);
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $payment = DB::transaction(function () use ($request, $validated): Payment {
            $reservation = Reservation::query()
                ->whereKey($validated['reservation_id'])
                ->lockForUpdate()
                ->first();

            if ($reservation === null || ! in_array($reservation->status->value, ReservationStatus::activeValues(), true)) {
                throw ValidationException::withMessages([
                    'reservation_id' => 'Seleccione uma reserva activa para registar o pagamento.',
                ]);
            }

            $paidAmount = (float) $reservation->payments()
                ->where('status', PaymentStatus::Paid->value)
                ->sum('amount');

            if ((float) $validated['amount'] > max(0, (float) $reservation->total_amount - $paidAmount)) {
                throw ValidationException::withMessages([
                    'amount' => 'O montante não pode exceder o saldo pendente da reserva.',
                ]);
            }

            $paymentMethod = PaymentMethod::query()
                ->whereKey($validated['payment_method_id'])
                ->where('active', true)
                ->lockForUpdate()
                ->first();

            if ($paymentMethod === null) {
                throw ValidationException::withMessages([
                    'payment_method_id' => 'Seleccione um método de pagamento activo.',
                ]);
            }

            if ($paymentMethod->requires_reference && empty($validated['reference'])) {
                throw ValidationException::withMessages([
                    'reference' => 'Este método de pagamento exige uma referência.',
                ]);
            }

            return Payment::query()->create([
                'reservation_id' => $reservation->id,
                'payment_method_id' => $paymentMethod->id,
                'recorded_by' => $request->user()->id,
                'amount' => $validated['amount'],
                'reference' => $validated['reference'] ?? null,
                'status' => PaymentStatus::Paid,
                'paid_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.payments.index')
            ->with('success', "Pagamento {$payment->receipt_code} registado.");
    }
}
