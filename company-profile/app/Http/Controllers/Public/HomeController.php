<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Kegiatan;
use App\Models\Pengurus;
use App\Models\Slider;
use App\Services\VideoEmbed;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = site_setting();

        return view('public.index', [
            'sliders' => Slider::active()->ordered()->get(),
            'videoEmbed' => VideoEmbed::embedUrl($settings->video_profile_url),
            'videoThumb' => VideoEmbed::thumbnailUrl($settings->video_profile_url),
            'beritaTerbaru' => Berita::published()->latestFirst()->limit(3)->get(),
            'kegiatanTerbaru' => Kegiatan::published()->latestFirst()->limit(3)->get(),
            'beritaUnggulan' => Berita::published()->where('is_featured', true)->latestFirst()->limit(3)->get(),
            'pengurusInti' => Pengurus::active()->where('level', 'ketua')->ordered()->get(),
        ]);
    }
}
