<?php

namespace App\Models\Concerns;

use App\Models\Business;
use App\Support\BusinessContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToBusiness
{
    public static function bootBelongsToBusiness(): void
    {
        static::creating(function ($model): void {
            if (empty($model->business_id) && ($business = BusinessContext::get())) {
                $model->business_id = $business->id;
            }
        });

        static::addGlobalScope('business', function (Builder $builder): void {
            if ($business = BusinessContext::get()) {
                $builder->where($builder->getModel()->getTable() . '.business_id', $business->id);
            }
        });
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
