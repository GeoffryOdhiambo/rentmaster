<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParkingSlot extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','property_id','slot_number','type','status',
        'monthly_fee','assigned_to_resident_id','notes',
    ];

    protected $casts = ['monthly_fee' => 'decimal:2'];

    const TYPES = ['covered'=>'Covered','open'=>'Open','disabled'=>'Disabled'];
    const STATUSES = ['available'=>'Available','occupied'=>'Occupied','reserved'=>'Reserved'];

    public function property(): BelongsTo { return $this->belongsTo(EstateProperty::class, 'property_id'); }
    public function resident(): BelongsTo { return $this->belongsTo(Resident::class, 'assigned_to_resident_id'); }
}
