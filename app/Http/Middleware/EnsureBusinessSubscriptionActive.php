<?php

namespace App\Http\Middleware;

use App\Support\BusinessContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBusinessSubscriptionActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $business = BusinessContext::get();

        if (! $business) {
            return $next($request);
        }

        if ($business->isSubscriptionActive()) {
            return $next($request);
        }

        return response()->view('subscription.expired', [
            'business' => $business,
        ], 402);
    }
}

