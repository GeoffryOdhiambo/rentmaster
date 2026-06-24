<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteVisit extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','listing_id','buyer_id','visitor_name','phone',
        'email','visit_date','status','feedback','notes',
    ];

    protected $casts = ['visit_date' => 'datetime'];

    public function listing(): BelongsTo { return $this->belongsTo(PropertyListing::class, 'listing_id'); }
    public function buyer(): BelongsTo { return $this->belongsTo(Buyer::class); }
}
