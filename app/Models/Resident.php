<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use App\Models\Concerns\Auditable;
use App\Models\Lease;
use App\Models\ResidentCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resident extends Model
{
    use BelongsToBusiness;
    use Auditable;

    public const STATUSES = [
        'active'      => 'Active',
        'vacated'     => 'Vacated',
        'blacklisted' => 'Blacklisted',
    ];

    protected $fillable = [
        'business_id',
        'resident_category_id',
        'property_unit_id',
        'name',
        'amount',
        'deposit_amount',
        'plot_number',
        'mobile_number',
        'alternative_phone',
        'email',
        'receipt_number',
        'id_number',
        'tenant_type',
        'move_in_date',
        'move_out_date',
        'emergency_contact_name',
        'emergency_contact_phone',
        'occupation',
        'status',
    ];

    protected $casts = [
        'amount'         => 'decimal:2',
        'deposit_amount' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ResidentCategory::class, 'resident_category_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(PropertyUnit::class, 'property_unit_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(ResidentVehicle::class);
    }
}
