<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'name',
    'module',
    'description',
])]
class Permission extends Model
{
    public function profiles(): BelongsToMany
    {
        return $this->belongsToMany(Profile::class, 'profile_permissions')->withTimestamps();
    }
}
