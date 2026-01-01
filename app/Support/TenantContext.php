<?php

namespace App\Support;

use App\Models\Business;

class TenantContext
{
    public static function business(): ?Business
    {
        return BusinessContext::get();
    }

    public static function baseDomain(): ?string
    {
        $configured = config('app.tenant_base_domain');
        if (is_string($configured) && trim($configured) !== '') {
            return strtolower(trim($configured));
        }

        $appUrl = config('app.url');
        if (! $appUrl) {
            return null;
        }

        return parse_url($appUrl, PHP_URL_HOST);
    }

    public static function tenantUrl(string $subdomain, string $path = '/'): string
    {
        $path = $path === '' ? '/' : $path;
        if (! str_starts_with($path, '/')) {
            $path = '/' . $path;
        }

        $baseDomain = self::baseDomain();
        $scheme = parse_url((string) config('app.url'), PHP_URL_SCHEME) ?: 'http';

        if ($baseDomain) {
            return sprintf('%s://%s.%s%s', $scheme, $subdomain, $baseDomain, $path);
        }

        return $path;
    }

    public static function baseUrl(string $path = '/'): string
    {
        $path = $path === '' ? '/' : $path;
        if (! str_starts_with($path, '/')) {
            $path = '/' . $path;
        }

        $baseDomain = self::baseDomain();
        $scheme = parse_url((string) config('app.url'), PHP_URL_SCHEME) ?: 'http';

        if ($baseDomain) {
            return sprintf('%s://%s%s', $scheme, $baseDomain, $path);
        }

        return $path;
    }
}
