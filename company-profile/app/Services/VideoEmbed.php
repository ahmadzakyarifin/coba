<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class VideoEmbed
{
    /**
     * Ubah URL YouTube/Vimeo apa pun menjadi URL embed yang aman.
     * Mengembalikan null bila format tidak dikenali.
     */
    public static function embedUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $url = trim($url);
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $path = (string) parse_url($url, PHP_URL_PATH);

        if (str_contains($host, 'youtu.be')) {
            $id = trim($path, '/');
            return $id ? "https://www.youtube.com/embed/{$id}" : null;
        }

        if (str_contains($host, 'youtube.com') || str_contains($host, 'youtube-nocookie.com')) {
            $v = request()->input('v');
            if (preg_match('/[?&]v=([\w-]{6,})/', $url, $m)) {
                return "https://www.youtube.com/embed/{$m[1]}";
            }
            if (str_starts_with($path, '/embed/')) {
                $id = trim(str_replace('/embed/', '', $path), '/');
                return $id ? "https://www.youtube.com/embed/{$id}" : null;
            }
            if (str_starts_with($path, '/shorts/')) {
                $id = trim(str_replace('/shorts/', '', $path), '/');
                return $id ? "https://www.youtube.com/embed/{$id}" : null;
            }
        }

        if (str_contains($host, 'vimeo.com')) {
            $id = trim($path, '/');
            if (preg_match('/^\d+$/', $id)) {
                return "https://player.vimeo.com/video/{$id}";
            }
        }

        return null;
    }

    public static function thumbnailUrl(?string $url): ?string
    {
        $embed = self::embedUrl($url);
        if (! $embed) {
            return null;
        }

        if (str_contains($embed, 'youtube.com/embed/')) {
            $id = basename($embed);
            return "https://img.youtube.com/vi/{$id}/hqdefault.jpg";
        }

        return null;
    }

    public static function isConfigured(?Setting $setting = null): bool
    {
        $setting ??= Cache::get(SettingService::CACHE_KEY);
        return $setting && self::embedUrl($setting->video_profile_url) !== null;
    }
}
