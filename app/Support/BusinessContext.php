<?php

namespace App\Support;

use App\Models\Business;

class BusinessContext
{
    protected static ?Business $business = null;

    public static function set(?Business $business): void
    {
        static::$business = $business;
    }

    public static function get(): ?Business
    {
        return static::$business;
    }
}
