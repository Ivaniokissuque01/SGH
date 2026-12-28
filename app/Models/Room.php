<?php

namespace App\Models;

use App\Enums\RoomStatus;
use Database\Factories\RoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Quarto individual do hotel, ligado à sua categoria (room_types) por room_type_id.
 * O preço efetivo usa price_per_night_override quando definido, ou herda o valor da categoria.
 */
#[Fillable([
    'room_type_id',
    'room_number',
    'floor',
    'price_per_night_override',
    'status',
    'image',
    'description',
])]
class Room extends Model
{
    /** @use HasFactory<RoomFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::created(function (Room $room): void {
            if ($room->room_code === null) {
                $room->forceFill([
                    'room_code' => sprintf('QRT-%03d', $room->getKey()),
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
            'floor' => 'integer',
            'price_per_night_override' => 'decimal:2',
            'status' => RoomStatus::class,
        ];
    }

    /**
     * Capacidade herdada da categoria (room_types.capacity) — evita duplicação na tabela rooms.
     */
    public function getCapacityAttribute(): int
    {
        return (int) ($this->roomType?->capacity ?? 0);
    }

    /**
     * Retorna a tarifa efetiva por noite: personalizada se existir, caso contrário a da categoria.
     */
    public function getEffectivePriceAttribute(): string
    {
        return (string) ($this->price_per_night_override ?? $this->roomType?->price_per_night ?? '0.00');
    }

    /**
     * Categoria do quarto (ex.: Standard, Deluxe, Suite Executiva).
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function reservationRooms(): HasMany
    {
        return $this->hasMany(ReservationRoom::class);
    }

    public function housekeepingTasks(): HasMany
    {
        return $this->hasMany(HousekeepingTask::class);
    }

    public function maintenanceOrders(): HasMany
    {
        return $this->hasMany(MaintenanceOrder::class);
    }
}
