<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\ContactMessageRequest;
use App\Models\PesanKontak;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KontakController extends Controller
{
    public function index(): View
    {
        return view('public.kontak');
    }

    public function store(ContactMessageRequest $request): RedirectResponse
    {
        PesanKontak::create($request->safe()->except(['website']));

        ActivityLogger::log('pesan_kontak_submitted', 'kontak', "Pesan kontak baru dari: {$request->nama}");

        return back()->with('success', 'Pesan Anda berhasil terkirim. Terima kasih!');
    }
}
