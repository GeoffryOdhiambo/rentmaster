<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;

class VendorContractor extends Model
{
    use BelongsToBusiness;

    public const TYPES = [
        'contractor'       => 'Contractor',
        'supplier'         => 'Supplier',
        'service_provider' => 'Service Provider',
    ];

    public const STATUSES = [
        'active'      => 'Active',
        'inactive'    => 'Inactive',
        'blacklisted' => 'Blacklisted',
    ];

    protected $fillable = [
        'business_id',
        'name',
        'type',
        'contact_name',
        'phone',
        'email',
        'address',
        'registration_number',
        'services',
        'contract_notes',
        'contract_start',
        'contract_end',
        'contract_value',
        'status',
        'rating',
        'performance_notes',
    ];

    protected $casts = [
        'contract_start'  => 'date',
        'contract_end'    => 'date',
        'contract_value'  => 'decimal:2',
    ];
}
