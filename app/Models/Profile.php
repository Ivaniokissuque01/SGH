<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Perfil de acesso do sistema (Administrador, Gerente, Recepcionista, Governança).
 * Liga-se às permissões pela tabela associativa explícita 'profile_permissions'.
 */
#[Fillable([
    'name',
    'slug',
    'description',
    'is_system',
])]
class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (Profile $profile): void {
            if (blank($profile->slug) && filled($profile->name)) {
                $profile->slug = Str::slug($profile->name);
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Permissões atribuídas ao perfil através da tabela associativa profile_permissions.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'profile_permissions')->withTimestamps();
    }
}
