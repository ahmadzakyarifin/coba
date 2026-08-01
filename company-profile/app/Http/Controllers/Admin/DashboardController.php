<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Kegiatan;
use App\Models\PesanKontak;
use App\Models\Pengurus;
use App\Models\Slider;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalBerita' => Berita::withTrashed()->count(),
            'totalKegiatan' => Kegiatan::withTrashed()->count(),
            'totalPengurus' => Pengurus::withTrashed()->count(),
            'totalSlider' => Slider::withTrashed()->count(),
            'pesanBelumDibaca' => PesanKontak::unread()->count(),
            'totalPesan' => PesanKontak::count(),
            'beritaTerbaru' => Berita::latestFirst()->limit(5)->get(),
            'kegiatanTerbaru' => Kegiatan::latestFirst()->limit(5)->get(),
        ]);
    }
}
