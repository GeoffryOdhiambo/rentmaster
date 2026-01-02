<?php

namespace App\Http\Middleware;

use App\Support\BusinessContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboardingCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && (string) ($user->role ?? '') === 'admin' && empty($user->business_id)) {
            return $next($request);
        }

        $business = BusinessContext::get() ?? $user?->business;
        if (! $business || $business->onboarding_completed_at) {
            return $next($request);
        }

        if (
            $request->routeIs('onboarding.*')
            || $request->routeIs('billing.*')
            || $request->routeIs('logout')
        ) {
            return $next($request);
        }

        return redirect()->route('onboarding.start');
    }
}
