<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PropertyListing extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','property_id','title','description','listing_type',
        'price','status','bedrooms','bathrooms','size_sqm',
        'location','address','features','is_published',
    ];

    protected $casts = ['price' => 'decimal:2','size_sqm' => 'decimal:2','is_published' => 'boolean'];

    const STATUSES = ['available'=>'Available','reserved'=>'Reserved','sold'=>'Sold','rented'=>'Rented'];
    const TYPES = ['sale'=>'For Sale','rent'=>'For Rent'];

    public function property(): BelongsTo { return $this->belongsTo(EstateProperty::class, 'property_id'); }
    public function siteVisits(): HasMany { return $this->hasMany(SiteVisit::class, 'listing_id'); }
    public function salesAgreements(): HasMany { return $this->hasMany(SalesAgreement::class, 'listing_id'); }
}
