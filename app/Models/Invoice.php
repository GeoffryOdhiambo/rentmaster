<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use BelongsToBusiness;
    use Auditable;
    protected $fillable = [
        'business_id',
        'resident_id',
        'service_charge_id',
        'number',
        'issue_date',
        'due_date',
        'total',
        'balance',
        'status',
        'notes',
        'tax_rate',
        'tax_amount',
    ];

    protected $casts = [
        'issue_date'  => 'date',
        'due_date'    => 'date',
        'total'       => 'decimal:2',
        'balance'     => 'decimal:2',
        'tax_rate'    => 'decimal:2',
        'tax_amount'  => 'decimal:2',
    ];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    public function serviceCharge(): BelongsTo
    {
        return $this->belongsTo(ServiceCharge::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(InvoiceAdjustment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return array{items_total:float,adjustments_total:float,paid_total:float,total:float,balance:float,status:string}
     */
    public function calculateTotals(): array
    {
        $itemsTotal       = (float) $this->items()->sum('line_total');
        $adjustmentsTotal = (float) $this->adjustments()->sum('amount');
        $subtotal         = $itemsTotal + $adjustmentsTotal;
        $taxRate          = (float) ($this->tax_rate ?? 0);
        $taxAmount        = round($subtotal * $taxRate / 100, 2);
        $total            = $subtotal + $taxAmount;
        $paid             = (float) $this->payments()->sum('amount');
        $balance          = $total - $paid;
        $status           = $balance > 0 ? 'pending' : 'closed';

        return [
            'items_total'       => $itemsTotal,
            'adjustments_total' => $adjustmentsTotal,
            'tax_amount'        => $taxAmount,
            'paid_total'        => $paid,
            'total'             => $total,
            'balance'           => $balance,
            'status'            => $status,
        ];
    }

    public function syncTotals(): void
    {
        $totals = $this->calculateTotals();

        $this->update([
            'tax_amount' => $totals['tax_amount'],
            'total'      => $totals['total'],
            'balance'    => $totals['balance'],
            'status'     => $totals['status'],
        ]);
    }
}
