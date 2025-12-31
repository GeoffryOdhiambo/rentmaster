<?php

namespace App\Http\Middleware;

use App\Support\RoleKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRoles
{
    /**
     * Usage: ->middleware('roles:owner,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }

        $allowed = collect($roles)
            ->flatMap(fn (string $token) => explode(',', $token))
            ->map(fn (string $token) => trim(strtolower($token)))
            ->filter()
            ->values()
            ->all();

        if (empty($allowed)) {
            abort(403);
        }

        $role = RoleKey::normalize($user->role ?? null);
        if (! in_array($role, $allowed, true)) {
            abort(403);
        }

        return $next($request);
    }
}

