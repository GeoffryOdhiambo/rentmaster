<?php

namespace App\Http\Middleware;

use App\Support\RoleCapabilities;
use App\Support\RoleKey;
use Closure;
use Illuminate\Http\Request;

class EnsureRoleCapability
{
    /**
     * Usage: ->middleware('capability:function_key,allowed1|allowed2')
     */
    public function handle(Request $request, Closure $next, string $functionKey, string $allowedList): mixed
    {
        $user = $request->user();

        $allowed = collect(explode('|', $allowedList))
            ->map(fn ($token) => trim(strtolower($token)))
            ->filter()
            ->all();

        if ($user && RoleKey::normalize($user->role ?? null) === 'owner') {
            return $next($request);
        }

        if (! $user || empty($allowed) || ! RoleCapabilities::allows($user->role, $functionKey, $allowed)) {
            abort(403);
        }

        return $next($request);
    }
}

