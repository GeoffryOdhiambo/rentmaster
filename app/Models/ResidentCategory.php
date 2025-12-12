<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResidentCategory extends Model
{
    use BelongsToBusiness;

    protected $fillable = [
        'business_id',
        'name',
        'description',
        'color',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }
}
