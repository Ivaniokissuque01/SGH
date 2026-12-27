<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Conta de acesso ao sistema.
 * Normalização:
 * - Não possui mais coluna 'is_admin': o privilégio vem do perfil (profile_id -> profiles.slug).
 * - Quando ligado a um employee (employee_id), o nome oficial é lido de employees.name.
 */
#[Fillable(['profile_id', 'employee_id', 'name', 'email', 'password', 'is_active', 'last_login_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Nome apresentado na interface: prefere o nome do funcionário vinculado.
     */
    public function getDisplayNameAttribute(): string
    {
        return (string) ($this->employee?->name ?? $this->name ?? $this->email);
    }

    /**
     * Administrador é determinado exclusivamente pelo perfil atribuído (sem coluna duplicada is_admin).
     */
    public function isAdmin(): bool
    {
        return $this->profile?->slug === 'administrador';
    }

    /**
     * Verifica se o utilizador possui determinada permissão através do perfil (profile_permissions).
     */
    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->profile?->permissions()->where('name', $permission)->exists() ?? false;
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function createdReservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'created_by');
    }

    public function checkedInStays(): HasMany
    {
        return $this->hasMany(Stay::class, 'checked_in_by');
    }

    public function checkedOutStays(): HasMany
    {
        return $this->hasMany(Stay::class, 'checked_out_by');
    }

    public function recordedConsumptions(): HasMany
    {
        return $this->hasMany(Consumption::class, 'recorded_by');
    }

    public function openedCashRegisters(): HasMany
    {
        return $this->hasMany(CashRegister::class, 'opened_by');
    }

    public function closedCashRegisters(): HasMany
    {
        return $this->hasMany(CashRegister::class, 'closed_by');
    }

    public function recordedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'recorded_by');
    }

    public function issuedInvoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'issued_by');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }
}
