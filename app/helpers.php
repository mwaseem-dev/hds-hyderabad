<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /**
     * Retrieve a site setting by key.
     *
     * Falls back to the explicitly passed $default ONLY when the key does not exist in settings.
     * An empty string or null stored for an existing key indicates an intentionally blank value.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        $settings = Setting::allCached();

        if (array_key_exists($key, $settings)) {
            return $settings[$key];
        }

        return $default;
    }
}

if (! function_exists('setting_rendered')) {
    /**
     * Retrieve a text setting with template placeholder replacements ({year}, {site_name}).
     */
    function setting_rendered(string $key, mixed $default = null): string
    {
        $value = (string) setting($key, $default);
        $siteName = (string) setting('site_name', 'HDS Hyderabad');
        $year = date('Y');

        return str_replace(['{year}', '{site_name}'], [$year, $siteName], $value);
    }
}
