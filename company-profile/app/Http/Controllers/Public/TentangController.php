<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\VideoEmbed;
use Illuminate\View\View;

class TentangController extends Controller
{
    public function index(): View
    {
        $settings = site_setting();

        return view('public.tentang', [
            'videoEmbed' => VideoEmbed::embedUrl($settings->video_profile_url),
            'videoThumb' => VideoEmbed::thumbnailUrl($settings->video_profile_url),
        ]);
    }
}
