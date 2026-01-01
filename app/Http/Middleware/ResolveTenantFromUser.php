<?php

namespace App\Http\Middleware;

use App\Models\Business;
use App\Support\BusinessContext;
use Closure;
use Illuminate\Http\Request;

class ResolveTenantFromUser
{
    public function handle(Request $request, Closure $next)
    {
        if (BusinessContext::get()) {
            return $next($request);
        }

        $user = $request->user();
        if (! $user || empty($user->business_id)) {
            return $next($request);
        }

        $business = Business::query()->find($user->business_id);
        if (! $business) {
            return $next($request);
        }

        if (! empty($business->subdomain)) {
            return $next($request);
        }

        BusinessContext::set($business);
        view()->share('currentBusiness', $business);
        config(['app.tenant_business_id' => $business->id]);

        return $next($request);
    }
}

