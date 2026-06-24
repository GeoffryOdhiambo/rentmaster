<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffMember extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','property_id','name','phone','email','id_number',
        'role','employment_type','hire_date','termination_date','salary','status','notes',
    ];

    protected $casts = ['hire_date' => 'date','termination_date' => 'date','salary' => 'decimal:2'];

    const ROLES = ['caretaker'=>'Caretaker','security_guard'=>'Security Guard','cleaner'=>'Cleaner','support'=>'Support Staff','other'=>'Other'];
    const EMPLOYMENT_TYPES = ['full_time'=>'Full Time','part_time'=>'Part Time','contract'=>'Contract'];

    public function property(): BelongsTo { return $this->belongsTo(EstateProperty::class, 'property_id'); }
}
