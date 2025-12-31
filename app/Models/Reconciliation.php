<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reconciliation extends Model
{
    use BelongsToBusiness;

    public const STATUS_PENDING = 'pending';
    public const STATUS_MATCHED = 'matched';
    public const STATUS_IGNORED = 'ignored';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'business_id',
        'payment_id',
        'source',
        'status',
        'occurred_on',
        'amount',
        'name',
        'reference',
        'plot_number',
        'matched_resident_id',
        'matched_invoice_id',
        'matched_service_charge_id',
        'raw',
        'processed_at',
    ];

    protected $casts = [
        'occurred_on' => 'date',
        'processed_at' => 'datetime',
        'amount' => 'decimal:2',
        'raw' => 'array',
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function matchedResident(): BelongsTo
    {
        return $this->belongsTo(Resident::class, 'matched_resident_id');
    }

    public function matchedInvoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'matched_invoice_id');
    }

    public function matchedServiceCharge(): BelongsTo
    {
        return $this->belongsTo(ServiceCharge::class, 'matched_service_charge_id');
    }
}

