<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePaymentRequest;
use App\Models\Payment;
use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'payment_method' => ['nullable', 'string', Rule::in(PaymentMethod::values())],
        ]);

        return view('admin.payments.list.index', [
            'payments' => Payment::query()
                ->with(['reservation.guest', 'invoice'])
                ->when($filters['payment_method'] ?? null, fn (Builder $query, string $method) => $query
                    ->where('payment_method', $method))
                ->orderByDesc('paid_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
            'paymentMethods' => PaymentMethod::cases(),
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

            $paymentMethod = PaymentMethod::from($validated['payment_method']);

            if ($paymentMethod->requiresReference() && empty($validated['reference'])) {
                throw ValidationException::withMessages([
                    'reference' => 'Este método de pagamento exige uma referência.',
                ]);
            }

            return Payment::query()->create([
                'reservation_id' => $reservation->id,
                'payment_method' => $paymentMethod,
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

    public function report(Request $request): Response
    {
        $filters = $request->validate([
            'payment_method' => ['nullable', 'string', Rule::in(PaymentMethod::values())],
            'status' => ['nullable', 'string', Rule::in(PaymentStatus::values())],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $payments = Payment::query()
            ->with(['reservation.guest', 'invoice', 'recorder'])
            ->when($filters['payment_method'] ?? null, fn (Builder $query, string $method) => $query
                ->where('payment_method', $method))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query
                ->where('status', $status))
            ->when($filters['start_date'] ?? null, fn (Builder $query, string $startDate) => $query
                ->whereDate('paid_at', '>=', $startDate))
            ->when($filters['end_date'] ?? null, fn (Builder $query, string $endDate) => $query
                ->whereDate('paid_at', '<=', $endDate))
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->get();

        $totalPaid = (float) $payments
            ->filter(fn (Payment $payment): bool => $payment->status === PaymentStatus::Paid)
            ->sum('amount');

        $totalsByMethod = collect(PaymentMethod::cases())
            ->map(function (PaymentMethod $method) use ($payments): array {
                $matched = $payments->filter(fn (Payment $p): bool => $p->payment_method === $method && $p->status === PaymentStatus::Paid);

                return [
                    'label' => $method->label(),
                    'count' => $matched->count(),
                    'total' => (float) $matched->sum('amount'),
                ];
            });

        return Pdf::loadView('admin.payments.report.index', [
            'payments' => $payments,
            'totalPaid' => $totalPaid,
            'totalsByMethod' => $totalsByMethod,
            'filters' => $filters,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-pagamentos.pdf');
    }
}
