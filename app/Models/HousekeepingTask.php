<?php

namespace App\Models;

use App\Enums\HousekeepingStatus;
use App\Enums\HousekeepingTaskType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'room_id',
    'assigned_to',
    'task_type',
    'status',
    'scheduled_at',
    'completed_at',
    'notes',
])]
class HousekeepingTask extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'task_type' => HousekeepingTaskType::class,
            'status' => HousekeepingStatus::class,
            'scheduled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assigned_to');
    }
}
