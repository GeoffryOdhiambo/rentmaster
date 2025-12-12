<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCharge extends Model
{
    use BelongsToBusiness;
    protected $fillable = [
        'business_id',
        'code',
        'name',
        'amount',
        'frequency',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
