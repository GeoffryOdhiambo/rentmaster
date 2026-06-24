<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','property_id','unit_id','resident_id',
        'type','subject','description','status','assigned_to',
        'resolved_at','resolution_notes','priority',
    ];

    protected $casts = ['resolved_at' => 'datetime'];

    const TYPES = ['plumbing'=>'Plumbing','noise'=>'Noise','security'=>'Security','maintenance'=>'Maintenance','electrical'=>'Electrical','other'=>'Other'];
    const PRIORITIES = ['low'=>'Low','normal'=>'Normal','high'=>'High','urgent'=>'Urgent'];

    public function property(): BelongsTo { return $this->belongsTo(EstateProperty::class, 'property_id'); }
    public function unit(): BelongsTo { return $this->belongsTo(PropertyUnit::class, 'unit_id'); }
    public function resident(): BelongsTo { return $this->belongsTo(Resident::class); }
    public function assignedUser(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
}
