<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;

class EnsureMpesaWebhookIp
{
    public function handle(Request $request, Closure $next)
    {
        $raw = (string) env('MPESA_IP_ALLOWLIST', '');
        $raw = trim($raw);

        if ($raw === '') {
            return $next($request);
        }

        $allowed = array_values(array_filter(array_map('trim', preg_split('/[\\s,]+/', $raw) ?: [])));
        if ($allowed === []) {
            return $next($request);
        }

        $ip = $request->ip();
        if ($ip && IpUtils::checkIp($ip, $allowed)) {
            return $next($request);
        }

        return response()->json([
            'message' => 'Forbidden.',
        ], 403);
    }
}

