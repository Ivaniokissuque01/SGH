<?php

namespace App\Models;

use App\Enums\DocumentType;
use App\Enums\EntityStatus;
use App\Enums\GuestType;
use Database\Factories\GuestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Cadastro unificado de hóspedes particulares e clientes empresariais
 * (substitui a antiga tabela separada 'clients').
 */
#[Fillable([
    'type',
    'name',
    'company_name',
    'tax_id',
    'document_type',
    'document_number',
    'phone',
    'email',
    'birth_date',
    'nationality',
    'address',
    'status',
    'notes',
])]
class Guest extends Model
{
    /** @use HasFactory<GuestFactory> */
    use HasFactory;

    /**
     * Gera automaticamente o código sequencial HSP-0001 após criação.
     */
    protected static function booted(): void
    {
        static::created(function (Guest $guest): void {
            if ($guest->guest_code === null) {
                $guest->forceFill([
                    'guest_code' => sprintf('HSP-%04d', $guest->getKey()),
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
            'type' => GuestType::class,
            'document_type' => DocumentType::class,
            'birth_date' => 'date',
            'status' => EntityStatus::class,
        ];
    }

    /**
     * Reservas em que este registo é o titular/pagador.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Reservas em que participa como hóspede/acompanhante (via pivot reservation_guests).
     */
    public function participatingReservations(): BelongsToMany
    {
        return $this->belongsToMany(Reservation::class, 'reservation_guests')
            ->withPivot(['reservation_room_id'])
            ->withTimestamps();
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
