<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'reservation_id',
    'room_id',
    'check_in_date',
    'check_out_date',
    'adults',
    'children',
    'nightly_rate',
    'subtotal_amount',
    'status',
])]
class ReservationRoom extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'adults' => 'integer',
            'children' => 'integer',
            'nightly_rate' => 'decimal:2',
            'subtotal_amount' => 'decimal:2',
            'status' => ReservationStatus::class,
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function stay(): HasOne
    {
        return $this->hasOne(Stay::class);
    }

    public function assignedGuests(): HasMany
    {
        return $this->hasMany(ReservationGuest::class);
    }

    public function consumptions(): HasMany
    {
        return $this->hasMany(Consumption::class);
    }
}
