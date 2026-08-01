<?php

use App\Models\Setting;
use App\Services\SettingService;

if (! function_exists('site_setting')) {
    /**
     * Helper global: ambil nilai pengaturan situs (cache).
     */
    function site_setting(?string $key = null)
    {
        $setting = SettingService::get();

        if ($key === null) {
            return $setting;
        }

        return $setting->{$key} ?? null;
    }
}

if (! function_exists('site_logo')) {
    /**
     * Path logo; fallback ke inisial nama situs bila belum diunggah.
     */
    function site_logo(): string
    {
        $logo = site_setting('logo_url');
        return $logo ?: asset('images/placeholder-logo.svg');
    }
}

if (! function_exists('site_name')) {
    function site_name(): string
    {
        return site_setting('site_name') ?: config('app.name', 'Company Profile');
    }
}
