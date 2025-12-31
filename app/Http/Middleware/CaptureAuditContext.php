<?php

namespace App\Http\Middleware;

use App\Support\Audit\AuditContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CaptureAuditContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $routeName = (string) ($request->route()?->getName() ?? '');
        $requestId = (string) ($request->headers->get('X-Request-Id') ?: Str::uuid());

        AuditContext::set([
            'route' => $routeName !== '' ? $routeName : null,
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_id' => $requestId,
        ]);

        return $next($request);
    }
}

