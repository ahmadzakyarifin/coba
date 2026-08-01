<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesanKontak;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesanKontakController extends Controller
{
    public function index(Request $request): View
    {
        $query = PesanKontak::query();

        if ($request->filled('filter')) {
            if ($request->filter === 'unread') {
                $query->unread();
            } elseif ($request->filter === 'read') {
                $query->where('is_read', true);
            }
        }

        return view('admin.kontak.index', [
            'pesan' => $query->orderByDesc('created_at')->paginate(10)->withQueryString(),
            'filter' => $request->filter,
        ]);
    }

    public function show(PesanKontak $pesan): View
    {
        if (! $pesan->is_read) {
            $pesan->update(['is_read' => true]);
            ActivityLogger::log('pesan_kontak_marked_read', 'kontak', "Pesan dibaca: {$pesan->nama}");
        }

        return view('admin.kontak.show', compact('pesan'));
    }

    public function updateResponse(Request $request, PesanKontak $pesan): RedirectResponse
    {
        $data = $request->validate([
            'catatan_respon' => ['nullable', 'string', 'max:2000'],
            'is_read' => ['nullable', 'boolean'],
        ]);

        $pesan->update([
            'catatan_respon' => $data['catatan_respon'] ?? null,
            'is_read' => $request->boolean('is_read', $pesan->is_read),
        ]);

        ActivityLogger::log('pesan_kontak_updated', 'kontak', "Catatan respon pesan dari: {$pesan->nama}");

        return back()->with('success', 'Catatan respon berhasil disimpan.');
    }

    public function toggleRead(PesanKontak $pesan): RedirectResponse
    {
        $pesan->update(['is_read' => ! $pesan->is_read]);

        ActivityLogger::log('pesan_kontak_marked_read', 'kontak', "Status baca pesan dari: {$pesan->nama}");

        return back()->with('success', 'Status pesan diperbarui.');
    }

    public function destroy(PesanKontak $pesan): RedirectResponse
    {
        $nama = $pesan->nama;
        $pesan->delete();

        ActivityLogger::log('pesan_kontak_deleted', 'kontak', "Pesan dari {$nama} dihapus");

        return back()->with('success', 'Pesan berhasil dihapus.');
    }
}
