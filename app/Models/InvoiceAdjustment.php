<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceAdjustment extends Model
{
    use BelongsToBusiness;
    use Auditable;

    public const TYPE_DEBIT = 'debit';
    public const TYPE_PENALTY = 'penalty';
    public const TYPE_INTEREST = 'interest';
    public const TYPE_WAIVER = 'waiver';
    public const TYPE_DISCOUNT = 'discount';
    public const TYPE_CREDIT = 'credit';
    public const TYPE_REFUND = 'refund';

    /**
     * @return array<string, array{label:string,direction:string}>
     */
    public const TYPES = [
        self::TYPE_PENALTY => ['label' => 'Penalty', 'direction' => 'debit'],
        self::TYPE_INTEREST => ['label' => 'Interest', 'direction' => 'debit'],
        self::TYPE_DEBIT => ['label' => 'Debit', 'direction' => 'debit'],
        self::TYPE_WAIVER => ['label' => 'Waiver', 'direction' => 'credit'],
        self::TYPE_DISCOUNT => ['label' => 'Discount', 'direction' => 'credit'],
        self::TYPE_CREDIT => ['label' => 'Credit note', 'direction' => 'credit'],
        self::TYPE_REFUND => ['label' => 'Refund', 'direction' => 'credit'],
    ];

    protected $fillable = [
        'business_id',
        'invoice_id',
        'service_charge_id',
        'created_by_user_id',
        'type',
        'amount',
        'source',
        'code',
        'applied_on',
        'description',
        'meta',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'applied_on' => 'date',
        'meta' => 'array',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function serviceCharge(): BelongsTo
    {
        return $this->belongsTo(ServiceCharge::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public static function directionForType(string $type): string
    {
        return self::TYPES[$type]['direction'] ?? 'debit';
    }

    public static function normalizeAmount(string $type, float $amount): float
    {
        $amount = abs($amount);
        return self::directionForType($type) === 'credit' ? -$amount : $amount;
    }
}
