<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingService
{
    public const CACHE_KEY = 'site_settings';

    public static function get(): Setting
    {
        $cached = Cache::get(self::CACHE_KEY);

        // Cache berisi object serialized dari versi kode lama (mis. setelah deploy)
        // → buang dan muat ulang agar tidak menjadi __PHP_Incomplete_Class.
        if ($cached instanceof Setting) {
            return $cached;
        }

        if ($cached !== null) {
            Cache::forget(self::CACHE_KEY);
        }

        $setting = Setting::query()->firstOrCreate(['id' => 1]);
        Cache::put(self::CACHE_KEY, $setting, now()->addHours(24));

        return $setting;
    }

    public static function refresh(): Setting
    {
        Cache::forget(self::CACHE_KEY);
        return self::get();
    }

    /**
     * Simpan logo/favicon/greeting_image: hapus file lama bila diganti.
     */
    public static function replaceImage(Setting $setting, ?string $field, $newFile): ?string
    {
        if (! $newFile) {
            return $setting->{$field};
        }

        $path = $newFile->store('settings', 'public');

        if ($setting->{$field} && str_starts_with($setting->{$field}, '/storage/')) {
            $old = str_replace('/storage/', '', $setting->{$field});
            Storage::disk('public')->delete($old);
        }

        return '/storage/'.$path;
    }
}
