<?php

namespace App\Http\Middleware;

use App\Models\Business;
use App\Support\BusinessContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetBusiness
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (BusinessContext::get()) {
            return $next($request);
        }

        $user = Auth::user();
        $business = null;

        if ($user?->role === 'admin') {
            $activeBusinessId = $request->session()->get('active_business_id') ?? $user->business_id;
            if ($activeBusinessId) {
                $business = Business::find($activeBusinessId);
            } elseif (! $request->routeIs('businesses.*', 'system.options.*', 'billing.index', 'logout')) {
                BusinessContext::set(null);
                view()->share('currentBusiness', null);

                return redirect()->route('businesses.index');
            }
        } elseif ($user) {
            $business = $user->business;
        }

        BusinessContext::set($business);
        view()->share('currentBusiness', $business);

        return $next($request);
    }
}
