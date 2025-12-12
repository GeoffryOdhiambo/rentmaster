<?php

namespace App\Support;

use App\Models\Business;

class BusinessContext
{
    protected static ?Business  = null;

    public static function set(?Business ): void
    {
        static:: = ;
    }

    public static function get(): ?Business
    {
        return static::;
    }
}
