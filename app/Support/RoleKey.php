<?php

namespace App\Support;

class RoleKey
{
    public static function normalize(?string $role): string
    {
        return strtolower(trim((string) $role));
    }
}

