<?php

namespace App\Support\Audit;

class AuditContext
{
    private static array $context = [];

    /**
     * @param  array<string, mixed>  $context
     */
    public static function set(array $context): void
    {
        self::$context = $context;
    }

    /**
     * @return array<string, mixed>
     */
    public static function get(): array
    {
        return self::$context;
    }
}

