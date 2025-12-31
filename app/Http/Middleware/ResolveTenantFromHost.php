<?php

namespace App\Http\Middleware;

use App\Models\Business;
use App\Support\BusinessContext;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;

class ResolveTenantFromHost
{
    public function handle(Request $request, Closure $next)
    {
        $business = $this->resolveBusiness($request);

        BusinessContext::set($business);
        view()->share('currentBusiness', $business);

        if ($business) {
            config(['app.tenant_business_id' => $business->id]);
        }

        return $next($request);
    }

    protected function resolveBusiness(Request $request): ?Business
    {
        $baseDomain = TenantContext::baseDomain();
        $host = strtolower($request->getHost());

        if ($baseDomain && $host === strtolower($baseDomain)) {
            return null;
        }

        if ($baseDomain && str_ends_with($host, $baseDomain)) {
            $subdomain = substr($host, 0, -1 * strlen($baseDomain));
            $subdomain = rtrim($subdomain, '.');

            if ($subdomain !== '' && ! in_array($subdomain, ['www', 'app'], true)) {
                $business = Business::query()
                    ->where('subdomain', $subdomain)
                    ->first();

                if ($business) {
                    return $business;
                }
            }
        }

        return Business::query()
            ->where('subdomain', $host)
            ->first();
    }
}

