<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','property_id','title','type','description',
        'reported_by','occurred_at','status','resolution_notes',
    ];

    protected $casts = ['occurred_at' => 'datetime'];

    const TYPES = ['theft'=>'Theft','vandalism'=>'Vandalism','trespass'=>'Trespass','medical'=>'Medical','fire'=>'Fire','other'=>'Other'];

    public function property(): BelongsTo { return $this->belongsTo(EstateProperty::class, 'property_id'); }
}
