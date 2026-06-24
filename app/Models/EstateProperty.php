<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstateProperty extends Model
{
    use BelongsToBusiness;

    protected $table = 'properties';

    const TYPE_BLOCK  = 'block';
    const TYPE_ESTATE = 'estate';

    protected $fillable = [
        'business_id',
        'name',
        'property_type',
        'location',
        'description',
    ];

    public function isEstate(): bool
    {
        return $this->property_type === self::TYPE_ESTATE;
    }

    public function unitLabel(): string
    {
        return $this->isEstate() ? 'Plot' : 'Unit';
    }

    public function unitNumberLabel(): string
    {
        return $this->isEstate() ? 'Plot Number' : 'Unit Number';
    }

    public function units(): HasMany
    {
        return $this->hasMany(PropertyUnit::class, 'property_id');
    }
}
