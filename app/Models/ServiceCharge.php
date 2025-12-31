<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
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

    protected $fillable = [
        'business_id',
        'code',
        'name',
        'amount',
        'next_due_date',
        'frequency',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'next_due_date' => 'date',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getFrequencyLabelAttribute(): string
    {
        return self::FREQUENCY_OPTIONS[$this->frequency] ?? ($this->frequency ?: '—');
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
