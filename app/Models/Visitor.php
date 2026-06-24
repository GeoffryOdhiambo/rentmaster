<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visitor extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','property_id','visitor_name','phone','id_number',
        'vehicle_registration','host_resident_id','host_name','purpose',
        'visitor_type','check_in_at','check_out_at','badge_number','notes',
    ];

    protected $casts = ['check_in_at' => 'datetime','check_out_at' => 'datetime'];

    public function property(): BelongsTo { return $this->belongsTo(EstateProperty::class, 'property_id'); }
    public function host(): BelongsTo { return $this->belongsTo(Resident::class, 'host_resident_id'); }

    public function isActive(): bool { return $this->check_in_at && !$this->check_out_at; }
}
