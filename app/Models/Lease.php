<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lease extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','resident_id','unit_id','start_date','end_date',
        'rent_amount','deposit_amount','deposit_paid','status',
        'renewal_notice_days','terms','notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'rent_amount' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'deposit_paid' => 'boolean',
    ];

    const STATUS_ACTIVE = 'active';
    const STATUS_EXPIRED = 'expired';
    const STATUS_TERMINATED = 'terminated';
    const STATUS_RENEWED = 'renewed';

    public function resident(): BelongsTo { return $this->belongsTo(Resident::class); }
    public function unit(): BelongsTo { return $this->belongsTo(PropertyUnit::class, 'unit_id'); }

    public function isExpiringSoon(int $days = 30): bool
    {
        return $this->status === self::STATUS_ACTIVE
            && $this->end_date->diffInDays(now(), false) <= 0
            && $this->end_date->diffInDays(now()) <= $days;
    }

    public function daysUntilExpiry(): int
    {
        return (int) now()->diffInDays($this->end_date, false);
    }
}
