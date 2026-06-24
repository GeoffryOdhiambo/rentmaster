<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UtilityReading extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','unit_id','utility_type','previous_reading',
        'current_reading','reading_date','rate_per_unit','amount','billed','invoice_id','notes',
    ];

    protected $casts = [
        'reading_date' => 'date',
        'previous_reading' => 'decimal:3',
        'current_reading' => 'decimal:3',
        'rate_per_unit' => 'decimal:4',
        'amount' => 'decimal:2',
        'billed' => 'boolean',
    ];

    const TYPES = ['water'=>'Water','electricity'=>'Electricity','gas'=>'Gas'];

    public function unit(): BelongsTo { return $this->belongsTo(PropertyUnit::class, 'unit_id'); }
    public function invoice(): BelongsTo { return $this->belongsTo(Invoice::class); }

    public function getUnitsConsumedAttribute(): float
    {
        return max(0, (float)$this->current_reading - (float)$this->previous_reading);
    }
}
