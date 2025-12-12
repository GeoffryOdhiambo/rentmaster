<?php

namespace App\Models\Concerns;

use App\Models\Business;
use App\Support\BusinessContext;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToBusiness
{
    public static function bootBelongsToBusiness(): void
    {
        static::creating(function (): void {
            if (empty(->business_id) && ( = BusinessContext::get())) {
                ->business_id = ->id;
            }
        });

        static::addGlobalScope('business', function (Builder ): void {
            if ( = BusinessContext::get()) {
                ->where(->getModel()->getTable() . '.business_id', ->id);
            }
        });
    }

    public function business()
    {
        return ->belongsTo(Business::class);
    }
}
