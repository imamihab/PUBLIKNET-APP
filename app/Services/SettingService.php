<?php

namespace App\Services;

use App\Models\Setting;

class SettingService
{
    public static function get($key, $default = null)
    {
        $setting = Setting::where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    public static function set($key, $value, $group = null)
    {
        return Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group
            ]
        );
    }
}