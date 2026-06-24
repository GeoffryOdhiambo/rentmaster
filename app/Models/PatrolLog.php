<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatrolLog extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','property_id','guard_name','patrol_start',
        'patrol_end','route_covered','observations','notes',
    ];

    protected $casts = ['patrol_start' => 'datetime','patrol_end' => 'datetime'];

    public function property(): BelongsTo { return $this->belongsTo(EstateProperty::class, 'property_id'); }

    public function durationMinutes(): ?int
    {
        if (!$this->patrol_end) return null;
        return (int) $this->patrol_start->diffInMinutes($this->patrol_end);
    }
}
