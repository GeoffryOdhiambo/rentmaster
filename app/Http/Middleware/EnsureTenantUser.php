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

        if (! $business || ! $user) {
            abort(403);
        }

        if ((int) $user->business_id !== (int) $business->id) {
            abort(403);
        }

        return $next($request);
    }
}

