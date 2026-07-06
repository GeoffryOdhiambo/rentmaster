<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use BelongsToBusiness;
    use Auditable;
    public const TYPES = [
        'rent'    => 'Rent',
        'deposit' => 'Deposit',
        'refund'  => 'Refund',
        'other'   => 'Other',
    ];

    protected $fillable = [
        'business_id',
        'resident_id',
        'service_charge_id',
        'type',
        'amount',
        'paid_on',
        'reference',
        'method',
        'notes',
        'deductions_notes',
        'invoice_id',
        'mpesa_transaction_id',
        'reconciliation_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_on' => 'date',
    ];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    public function serviceCharge(): BelongsTo
    {
        return $this->belongsTo(ServiceCharge::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function mpesaTransaction(): BelongsTo
    {
        return $this->belongsTo(MpesaTransaction::class);
    }

    public function reconciliation(): BelongsTo
    {
        return $this->belongsTo(Reconciliation::class);
    }
}
