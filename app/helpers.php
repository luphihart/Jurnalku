<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('setting')) {
    /**
     * Get setting value by key.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting(string $key, $default = null)
    {
        return Cache::remember('setting_' . $key, 86400, function () use ($key, $default) {
            $setting = Setting::where('key', $key)->first();
            return $setting && $setting->value !== null ? $setting->value : $default;
        });
    }
}
