<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PropertyUnit extends Model
{
    use BelongsToBusiness;

    public const STATUS_VACANT = 'vacant';
    public const STATUS_OCCUPIED = 'occupied';
    public const STATUS_RESERVED = 'reserved';
    public const STATUS_MAINTENANCE = 'maintenance';

    protected $fillable = [
        'business_id',
        'property_id',
        'unit_number',
        'type',
        'rent_amount',
        'occupancy_status',
    ];

    protected $casts = [
        'rent_amount' => 'decimal:2',
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_VACANT => 'Vacant',
            self::STATUS_OCCUPIED => 'Occupied',
            self::STATUS_RESERVED => 'Reserved',
            self::STATUS_MAINTENANCE => 'Maintenance',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(EstateProperty::class, 'property_id');
    }

    public function resident(): HasOne
    {
        return $this->hasOne(Resident::class, 'property_unit_id');
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class, 'unit_id');
    }
}
