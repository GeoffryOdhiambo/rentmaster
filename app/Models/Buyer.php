<?php
namespace App\Models;
use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buyer extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id','name','phone','email','id_number',
        'type','company_name','source','notes',
    ];

    const SOURCES = ['referral'=>'Referral','walk_in'=>'Walk In','online'=>'Online','agent'=>'Agent'];

    public function siteVisits(): HasMany { return $this->hasMany(SiteVisit::class); }
    public function agreements(): HasMany { return $this->hasMany(SalesAgreement::class); }
}
