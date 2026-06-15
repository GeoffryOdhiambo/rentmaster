<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class ServiceCharge extends Model
{
    use BelongsToBusiness;
    use Auditable;
    public const FREQUENCY_OPTIONS = [
        'one_time' => 'One-time',
        'weekly' => 'Weekly',
        'biweekly' => 'Every 2 weeks',
        'monthly' => 'Monthly',
        'quarterly' => 'Quarterly',
        'biannually' => 'Bi-annually',
        'annually' => 'Annually',
        'custom_schedule' => 'Custom schedule',
    ];
    public const LATE_FEE_TYPES = [
        'fixed' => 'Fixed amount',
        'percent' => 'Percent of balance',
    ];
    public const CHARGE_BEHAVIORS = [
        'fixed' => 'Fixed property charge',
        'variable' => 'Variable tenant charge',
    ];

    protected $fillable = [
        'business_id',
        'property_id',
        'code',
        'name',
        'amount',
        'charge_behavior',
        'next_due_date',
        'frequency',
        'description',
        'late_fee_type',
        'late_fee_value',
        'late_fee_grace_days',
        'interest_rate',
        'interest_grace_days',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'next_due_date' => 'date',
        'late_fee_value' => 'decimal:2',
        'late_fee_grace_days' => 'integer',
        'interest_rate' => 'decimal:2',
        'interest_grace_days' => 'integer',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(EstateProperty::class, 'property_id');
    }

    public function getFrequencyLabelAttribute(): string
    {
        return self::FREQUENCY_OPTIONS[$this->frequency] ?? ($this->frequency ?: '-');
    }

    public function getBehaviorLabelAttribute(): string
    {
        return self::CHARGE_BEHAVIORS[$this->charge_behavior] ?? 'Fixed property charge';
    }

    public function advanceNextDueDate(): void
    {
        if (! $this->next_due_date) {
            return;
        }

        $current = $this->next_due_date instanceof Carbon ? $this->next_due_date->copy() : Carbon::parse($this->next_due_date);

        $next = match ($this->frequency) {
            'weekly' => $current->copy()->addWeek(),
            'biweekly' => $current->copy()->addWeeks(2),
            'monthly' => $current->copy()->addMonthNoOverflow(),
            'quarterly' => $current->copy()->addMonthsNoOverflow(3),
            'biannually' => $current->copy()->addMonthsNoOverflow(6),
            'annually' => $current->copy()->addYear(),
            'one_time', 'custom_schedule', null => null,
            default => null,
        };

        $this->next_due_date = $next?->toDateString();
        $this->save();
    }
}
