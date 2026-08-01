<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengurusRequest;
use App\Models\Pengurus;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengurusController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pengurus::query();

        if ($request->filled('level') && $request->level !== 'all') {
            $query->where('level', $request->level);
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%'.$request->q.'%')
                    ->orWhere('jabatan', 'like', '%'.$request->q.'%')
                    ->orWhere('wilayah', 'like', '%'.$request->q.'%');
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'trashed') {
                $query->onlyTrashed();
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        return view('admin.pengurus.index', [
            'pengurus' => $query->ordered()->paginate(12)->withQueryString(),
            'levels' => Pengurus::levels(),
            'level' => $request->level,
            'q' => $request->q,
            'status' => $request->status,
        ]);
    }

    public function create(): View
    {
        return view('admin.pengurus.create', [
            'levels' => Pengurus::levels(),
        ]);
    }

    public function store(PengurusRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['foto']);
        $data['foto'] = $this->storeImage($request->file('foto'));
        $data['is_active'] = $request->boolean('is_active');
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        Pengurus::create($data);

        ActivityLogger::log('pengurus_created', 'pengurus', "Pengurus ditambahkan: {$data['nama']} ({$data['jabatan']})");

        return redirect()->route('admin.pengurus.index')->with('success', 'Data pengurus berhasil ditambahkan.');
    }

    public function edit(Pengurus $pengurus): View
    {
        return view('admin.pengurus.edit', [
            'pengurus' => $pengurus,
            'levels' => Pengurus::levels(),
        ]);
    }

    public function update(PengurusRequest $request, Pengurus $pengurus): RedirectResponse
    {
        $data = $request->safe()->except(['foto']);
        $data['is_active'] = $request->boolean('is_active');
        $data['updated_by'] = auth()->id();

        if ($request->hasFile('foto')) {
            $this->deleteImage($pengurus->foto);
            $data['foto'] = $this->storeImage($request->file('foto'));
        }

        $pengurus->update($data);

        ActivityLogger::log('pengurus_updated', 'pengurus', "Pengurus diubah: {$data['nama']}");

        return redirect()->route('admin.pengurus.index')->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function toggleActive(Request $request, Pengurus $pengurus): RedirectResponse
    {
        $pengurus->update(['is_active' => $request->boolean('is_active')]);

        ActivityLogger::log('pengurus_updated', 'pengurus', "Status pengurus diubah: {$pengurus->nama}");

        return back()->with('success', 'Status pengurus diperbarui.');
    }

    public function destroy(Pengurus $pengurus): RedirectResponse
    {
        $nama = $pengurus->nama;
        $pengurus->delete();

        ActivityLogger::log('pengurus_deleted', 'pengurus', "Pengurus dihapus: {$nama}");

        return back()->with('success', 'Data pengurus dipindahkan ke trash.');
    }

    public function restore($id): RedirectResponse
    {
        $pengurus = Pengurus::withTrashed()->findOrFail($id);
        $pengurus->restore();

        ActivityLogger::log('pengurus_restored', 'pengurus', "Pengurus dipulihkan: {$pengurus->nama}");

        return back()->with('success', 'Data pengurus berhasil dipulihkan.');
    }

    public function forceDelete($id): RedirectResponse
    {
        $pengurus = Pengurus::withTrashed()->findOrFail($id);
        $nama = $pengurus->nama;
        $this->deleteImage($pengurus->foto);
        $pengurus->forceDelete();

        ActivityLogger::log('pengurus_deleted', 'pengurus', "Pengurus dihapus permanen: {$nama}");

        return back()->with('success', 'Data pengurus dihapus permanen.');
    }

    private function storeImage($file): ?string
    {
        if (! $file) {
            return null;
        }

        return '/storage/'.$file->store('pengurus', 'public');
    }

    private function deleteImage(?string $url): void
    {
        if ($url && str_starts_with($url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $url));
        }
    }
}
