<?php

namespace App\Http\Middleware;

use App\Support\BusinessContext;
use Closure;
use Illuminate\Http\Request;

class EnsureTenant
{
    public function handle(Request $request, Closure $next)
    {
        if (! BusinessContext::get()) {
            $user = $request->user();
            $isPlatformAdmin = $user && (string) $user->role === 'admin' && empty($user->business_id);
            if ($isPlatformAdmin && $request->routeIs('billing.index')) {
                return $next($request);
            }

            abort(404);
        }

        return $next($request);
    }
}
