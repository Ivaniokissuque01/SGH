<?php

namespace App\Models;

<<<<<<< HEAD
use App\Enums\ReservationSource;
use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * Cabeçalho da reserva (suporta 1 ou vários quartos via reservation_rooms).
 * A intenção (reservation) fica separada da estadia real (stays).
 */
#[Fillable([
    'guest_id',
    'created_by',
    'check_in_date',
    'check_out_date',
    'discount_amount',
    'tax_amount',
    'total_amount',
    'status',
    'source',
    'notes',
])]
class Reservation extends Model
{
    protected static function booted(): void
    {
        static::created(function (Reservation $reservation): void {
            if ($reservation->reservation_code === null) {
                $year = ($reservation->created_at ?? now())->format('Y');

                $reservation->forceFill([
                    'reservation_code' => sprintf('RES-%s-%04d', $year, $reservation->getKey()),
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
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'status' => ReservationStatus::class,
            'source' => ReservationSource::class,
        ];
    }
=======
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'guest_id',
])]
class Reservation extends Model
{
    /** @use HasFactory<ReservationFactory> */
    use HasFactory;
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

<<<<<<< HEAD
    /**
     * Utilizador que criou a reserva (FK explícita created_by; nullable até Fase 6).
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Quartos alocados nesta reserva (suporta reservas de grupo).
     */
    public function reservationRooms(): HasMany
    {
        return $this->hasMany(ReservationRoom::class);
    }

    /**
     * Estadias reais (check-in/check-out) de cada quarto reservado.
     */
    public function stays(): HasManyThrough
    {
        return $this->hasManyThrough(Stay::class, ReservationRoom::class);
    }

    public function reservationGuests(): HasMany
    {
        return $this->hasMany(ReservationGuest::class);
    }

    public function guests(): BelongsToMany
    {
        return $this->belongsToMany(Guest::class, 'reservation_guests')
            ->withPivot(['reservation_room_id'])
            ->withTimestamps();
    }

    public function consumptions(): HasMany
    {
        return $this->hasMany(Consumption::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
=======
    public function serviceConsumptions(): HasMany
    {
        return $this->hasMany(ServiceConsumption::class);
>>>>>>> 42bcb412844b9343fbd974fa383b0d1f0bc42935
    }
}
