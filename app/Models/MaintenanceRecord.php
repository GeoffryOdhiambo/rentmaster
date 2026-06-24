<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRecord extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'property_id',
        'unit_id',
        'issue',
        'cost',
        'date',
        'status',
        'notes',
        'scheduled_service_id',
    ];

    protected $casts = [
        'date' => 'date',
        'cost' => 'decimal:2',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_ONGOING = 'ongoing';
    const STATUS_COMPLETED = 'completed';

    public function property(): BelongsTo
    {
        return $this->belongsTo(EstateProperty::class, 'property_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(PropertyUnit::class, 'unit_id');
    }

    public function scheduledService(): BelongsTo
    {
        return $this->belongsTo(ScheduledService::class, 'scheduled_service_id');
    }
}
