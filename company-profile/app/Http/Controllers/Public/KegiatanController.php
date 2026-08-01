<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Kegiatan::published()->latestFirst();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        return view('public.kegiatan.index', [
            'kegiatan' => $query->paginate(9)->withQueryString(),
            'kategori' => $request->kategori,
            'kategoris' => Kegiatan::published()->select('kategori')->distinct()->whereNotNull('kategori')->pluck('kategori'),
        ]);
    }

    public function show(string $slug): View
    {
        $kegiatan = Kegiatan::published()->where('slug', $slug)->with('gallery')->firstOrFail();

        return view('public.kegiatan.show', [
            'kegiatan' => $kegiatan,
            'kegiatanLain' => Kegiatan::published()->where('id', '!=', $kegiatan->id)->latestFirst()->limit(4)->get(),
        ]);
    }
}
