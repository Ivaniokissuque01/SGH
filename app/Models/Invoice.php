<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'reservation_id',
    'guest_id',
    'issued_by',
    'subtotal_rooms',
    'subtotal_services',
    'discount_total',
    'tax_total',
    'grand_total',
    'status',
    'issued_at',
    'notes',
])]
class Invoice extends Model
{
    protected static function booted(): void
    {
        static::created(function (Invoice $invoice): void {
            if ($invoice->invoice_number === null) {
                $year = ($invoice->issued_at ?? $invoice->created_at ?? now())->format('Y');

                $invoice->forceFill([
                    'invoice_number' => sprintf('FT %s/%04d', $year, $invoice->getKey()),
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
            'subtotal_rooms' => 'decimal:2',
            'subtotal_services' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'tax_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'status' => InvoiceStatus::class,
            'issued_at' => 'datetime',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * Itens detalhados e congelados na factura (diárias, consumos, descontos).
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /**
     * Pagamentos vinculados a esta factura.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
