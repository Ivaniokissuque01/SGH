<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Característica/comodidade normalizada de um tipo de quarto
 * (ex.: Ar condicionado, Wi-Fi, Varanda, Vista Baía).
 */
#[Fillable(['name', 'icon'])]
class Feature extends Model
{
    public function roomTypes(): BelongsToMany
    {
        return $this->belongsToMany(RoomType::class, 'room_type_features')->withTimestamps();
    }
}
