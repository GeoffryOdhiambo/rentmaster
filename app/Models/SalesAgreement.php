<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesAgreement extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','listing_id','buyer_id','agreed_price',
        'commission_rate','commission_amount','agreement_date',
        'completion_date','status','notes',
    ];

    protected $casts = [
        'agreed_price' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'agreement_date' => 'date',
        'completion_date' => 'date',
    ];

    const STATUSES = ['draft'=>'Draft','signed'=>'Signed','completed'=>'Completed','cancelled'=>'Cancelled'];

    public function listing(): BelongsTo { return $this->belongsTo(PropertyListing::class, 'listing_id'); }
    public function buyer(): BelongsTo { return $this->belongsTo(Buyer::class); }
}
