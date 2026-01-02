<?php

namespace App\Http\Middleware;

use App\Support\BusinessContext;
use Closure;
use Illuminate\Http\Request;

class EnsureTenantUser
{
    public function handle(Request $request, Closure $next)
    {
        $business = BusinessContext::get();
        $user = $request->user();

        if ((string) ($user->role ?? '') === 'admin' && empty($user->business_id)) {
            if (! $business && $request->routeIs('billing.index')) {
                return $next($request);
            }

            return $next($request);
        }

        if (! $business || ! $user) {
            abort(403);
        }

        if ((int) $user->business_id !== (int) $business->id) {
            abort(403);
        }

        return $next($request);
    }
}
