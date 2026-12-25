<?php

namespace App\Models;

use Database\Factories\RoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'room_number',
    'room_type_id',
    'room_type',
    'floor',
    'capacity',
    'price_per_night',
    'status',
    'image',
    'description',
])]
class Room extends Model
{
    /** @use HasFactory<RoomFactory> */
    use HasFactory;

    public const STATUS_AVAILABLE = 'Disponível';

    public const STATUS_OCCUPIED = 'Ocupado';

    public const STATUS_RESERVED = 'Reservado';

    public const STATUS_CLEANING = 'Em limpeza';

    public const STATUS_MAINTENANCE = 'Em manutenção';

    public const STATUS_INACTIVE = 'Inactivo';

    /**
     * @var list<string>
     */
    public const STATUSES = [
        self::STATUS_AVAILABLE,
        self::STATUS_OCCUPIED,
        self::STATUS_RESERVED,
        self::STATUS_CLEANING,
        self::STATUS_MAINTENANCE,
        self::STATUS_INACTIVE,
    ];

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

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
}
