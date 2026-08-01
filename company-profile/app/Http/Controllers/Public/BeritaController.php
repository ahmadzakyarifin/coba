<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Berita::published()->latestFirst();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%'.$request->q.'%')
                    ->orWhere('ringkasan', 'like', '%'.$request->q.'%');
            });
        }

        return view('public.berita.index', [
            'berita' => $query->paginate(9)->withQueryString(),
            'kategori' => $request->kategori,
            'q' => $request->q,
            'kategoris' => Berita::published()->select('kategori')->distinct()->whereNotNull('kategori')->pluck('kategori'),
        ]);
    }

    public function show(string $slug): View
    {
        $berita = Berita::published()->where('slug', $slug)->firstOrFail();

        $berita->increment('views');

        return view('public.berita.show', [
            'berita' => $berita,
            'beritaLain' => Berita::published()->where('id', '!=', $berita->id)->latestFirst()->limit(4)->get(),
        ]);
    }
}
