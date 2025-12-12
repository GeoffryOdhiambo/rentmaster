<?php

namespace App\Support;

use App\Models\SystemSetting;

class SystemSettings
{
    protected static ?SystemSetting $settings = null;

    public static function get(): SystemSetting
    {
        if (! static::$settings) {
            static::$settings = SystemSetting::current();
        }

        return static::$settings;
    }

    public static function refresh(): void
    {
        static::$settings = null;
    }
}
