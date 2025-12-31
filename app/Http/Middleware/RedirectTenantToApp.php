<?php

namespace App\Http\Middleware;

use App\Support\BusinessContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectTenantToApp
{
    public function handle(Request $request, Closure $next)
    {
        if (! BusinessContext::get()) {
            return $next($request);
        }

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('login');
    }
}

