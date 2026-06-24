<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','property_id','name','category','serial_number',
        'purchase_date','purchase_cost','condition','warranty_expiry',
        'next_service_date','service_interval_months','notes',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_expiry' => 'date',
        'next_service_date' => 'date',
        'purchase_cost' => 'decimal:2',
    ];

    const CATEGORIES = ['pump'=>'Water Pump','generator'=>'Generator','elevator'=>'Elevator','cctv'=>'CCTV Camera','fire_extinguisher'=>'Fire Extinguisher','other'=>'Other'];
    const CONDITIONS = ['good'=>'Good','fair'=>'Fair','poor'=>'Poor','out_of_service'=>'Out of Service'];

    public function property(): BelongsTo { return $this->belongsTo(EstateProperty::class, 'property_id'); }
}
