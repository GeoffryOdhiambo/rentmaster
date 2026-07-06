<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResidentVehicle extends Model
{
    use BelongsToBusiness;

    public const TYPES = [
        'car'        => 'Car',
        'motorcycle' => 'Motorcycle',
        'truck'      => 'Truck',
        'van'        => 'Van',
        'other'      => 'Other',
    ];

    protected $fillable = [
        'business_id',
        'resident_id',
        'plate_number',
        'make',
        'model',
        'color',
        'year',
        'vehicle_type',
        'notes',
    ];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }
}
