<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstateProperty extends Model
{
    use BelongsToBusiness;

    protected $table = 'properties';

    protected $fillable = [
        'business_id',
        'name',
        'location',
        'description',
    ];

    public function units(): HasMany
    {
        return $this->hasMany(PropertyUnit::class, 'property_id');
    }
}
