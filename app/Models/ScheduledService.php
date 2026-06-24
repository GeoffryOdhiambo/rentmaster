<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScheduledService extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'property_id',
        'unit_id',
        'service_name',
        'description',
        'frequency',
        'next_service_date',
        'estimated_cost',
        'notes',
        'is_completed',
    ];

    protected $casts = [
        'next_service_date' => 'date',
        'estimated_cost' => 'decimal:2',
        'is_completed' => 'boolean',
    ];

    const FREQUENCY_ONE_TIME  = 'one_time';
    const FREQUENCY_WEEKLY    = 'weekly';
    const FREQUENCY_MONTHLY   = 'monthly';
    const FREQUENCY_QUARTERLY = 'quarterly';
    const FREQUENCY_YEARLY    = 'yearly';

    public function property(): BelongsTo
    {
        return $this->belongsTo(EstateProperty::class, 'property_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(PropertyUnit::class, 'unit_id');
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class, 'scheduled_service_id');
    }

    public function dueDateStatus(): string
    {
        if ($this->is_completed) {
            return 'completed';
        }

        $today = Carbon::today();
        $due = Carbon::instance($this->next_service_date);

        if ($due->lt($today)) {
            return 'overdue';
        }

        if ($due->diffInDays($today) <= 7) {
            return 'due_soon';
        }

        return 'upcoming';
    }

    public function advanceNextServiceDate(): void
    {
        $current = Carbon::instance($this->next_service_date);

        $next = match ($this->frequency) {
            self::FREQUENCY_WEEKLY    => $current->addWeek(),
            self::FREQUENCY_MONTHLY   => $current->addMonth(),
            self::FREQUENCY_QUARTERLY => $current->addMonths(3),
            self::FREQUENCY_YEARLY    => $current->addYear(),
            default => null,
        };

        if ($next) {
            $this->update(['next_service_date' => $next]);
        } else {
            $this->update(['is_completed' => true]);
        }
    }
}
