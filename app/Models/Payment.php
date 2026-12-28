<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'reservation_id',
    'invoice_id',
    'payment_method_id',
    'cash_register_id',
    'recorded_by',
    'amount',
    'status',
    'reference',
    'paid_at',
    'notes',
])]
class Payment extends Model
{
    protected static function booted(): void
    {
        static::created(function (Payment $payment): void {
            if ($payment->receipt_code === null) {
                $year = ($payment->paid_at ?? $payment->created_at ?? now())->format('Y');

                $payment->forceFill([
                    'receipt_code' => sprintf('REC-%s-%04d', $year, $payment->getKey()),
                ])->saveQuietly();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'status' => PaymentStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Factura associada a este pagamento (opcional para permitir sinal antes da emissão).
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function cashRegister(): BelongsTo
    {
        return $this->belongsTo(CashRegister::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
