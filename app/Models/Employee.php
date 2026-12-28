<?php

namespace App\Models;

use App\Enums\EntityStatus;
use Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'name',
    'role_title',
    'phone',
    'admission_date',
    'status',
    'image',
])]
class Employee extends Model
{
    /** @use HasFactory<EmployeeFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::created(function (Employee $employee): void {
            if ($employee->employee_code === null) {
                $employee->forceFill([
                    'employee_code' => sprintf('FUN-%03d', $employee->getKey()),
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
            'admission_date' => 'date',
            'status' => EntityStatus::class,
        ];
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function housekeepingTasks(): HasMany
    {
        return $this->hasMany(HousekeepingTask::class, 'assigned_to');
    }

    public function maintenanceOrders(): HasMany
    {
        return $this->hasMany(MaintenanceOrder::class, 'assigned_to');
    }
}
