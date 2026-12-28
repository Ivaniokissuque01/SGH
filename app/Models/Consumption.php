<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Representa um consumo efetivamente lançado na conta de uma reserva.
 * Guarda unit_price como snapshot para preservar o valor cobrado mesmo que
 * o preço do serviço mude posteriormente no catálogo.
 */
#[Fillable([
    'reservation_id',
    'reservation_room_id',
    'service_id',
    'recorded_by',
    'quantity',
    'unit_price',
    'consumed_at',
    'notes',
])]
class Consumption extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'consumed_at' => 'datetime',
        ];
    }

    /**
     * Total calculado dinamicamente (quantity * unit_price) — evita armazenar coluna redundante.
     */
    public function getTotalPriceAttribute(): string
    {
        return number_format($this->quantity * (float) $this->unit_price, 2, '.', '');
    }

    /**
     * Reserva principal onde o consumo será faturado.
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Quarto específico da reserva (opcional — útil em reservas de grupo).
     */
    public function reservationRoom(): BelongsTo
    {
        return $this->belongsTo(ReservationRoom::class);
    }

    /**
     * Item original do catálogo de serviços.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Utilizador que registou o consumo (FK explícita recorded_by; nullable até Fase 6).
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
