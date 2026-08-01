<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengurusController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pengurus::active()->ordered();

        if ($request->filled('level') && in_array($request->level, ['ketua', 'dpp', 'dpd', 'dpc'], true)) {
            $query->where('level', $request->level);
        }

        if ($request->filled('wilayah')) {
            $query->where('wilayah', 'like', '%'.$request->wilayah.'%');
        }

        return view('public.kepengurusan', [
            'pengurus' => $query->paginate(12)->withQueryString(),
            'levels' => Pengurus::levels(),
            'level' => $request->level,
            'wilayah' => $request->wilayah,
            'wilayahs' => Pengurus::active()->select('wilayah')->distinct()->whereNotNull('wilayah')->orderBy('wilayah')->pluck('wilayah'),
        ]);
    }
}
