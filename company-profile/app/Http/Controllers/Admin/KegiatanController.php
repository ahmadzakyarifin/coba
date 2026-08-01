<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KegiatanRequest;
use App\Models\Kegiatan;
use App\Models\KegiatanGallery;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Kegiatan::query();

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%'.$request->q.'%')
                    ->orWhere('lokasi', 'like', '%'.$request->q.'%');
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            } elseif ($request->status === 'trashed') {
                $query->onlyTrashed();
            }
        }

        return view('admin.kegiatan.index', [
            'kegiatan' => $query->latestFirst()->paginate(10)->withQueryString(),
            'status' => $request->status,
            'q' => $request->q,
        ]);
    }

    public function create(): View
    {
        return view('admin.kegiatan.create');
    }

    public function store(KegiatanRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['gambar', 'gallery', 'gallery_captions']);
        $data['tags'] = $this->parseTags($request->input('tags_text'));
        $data['slug'] = $data['slug'] ?? '';
        $data['slug'] = $data['slug'] ?: Str::slug($data['judul']);
        $data['slug'] = $this->uniqueSlug($data['slug']);
        $data['gambar'] = $this->storeImage($request->file('gambar'));
        $data['is_published'] = $request->boolean('is_published');
        $data['tanggal'] = $data['tanggal'] ?: now()->toDateString();
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $kegiatan = Kegiatan::create($data);
        $this->storeGallery($kegiatan, $request);

        ActivityLogger::log('kegiatan_published', 'kegiatan', "Kegiatan dibuat: {$data['judul']}");

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan): View
    {
        return view('admin.kegiatan.edit', [
            'kegiatan' => $kegiatan->load('gallery'),
        ]);
    }

    public function update(KegiatanRequest $request, Kegiatan $kegiatan): RedirectResponse
    {
        $data = $request->safe()->except(['gambar', 'gallery', 'gallery_captions']);
        $data['tags'] = $this->parseTags($request->input('tags_text'));
        $data['slug'] = $data['slug'] ?? '';
        $data['slug'] = $data['slug'] ?: Str::slug($data['judul']);
        if ($kegiatan->slug !== $data['slug']) {
            $data['slug'] = $this->uniqueSlug($data['slug'], $kegiatan->id);
        }
        $data['is_published'] = $request->boolean('is_published');
        $data['updated_by'] = auth()->id();

        if ($request->hasFile('gambar')) {
            $this->deleteImage($kegiatan->gambar);
            $data['gambar'] = $this->storeImage($request->file('gambar'));
        }

        $kegiatan->update($data);

        // galeri: tambah foto baru, hapus yang ditandai
        if ($request->hasFile('gallery')) {
            $this->storeGallery($kegiatan, $request);
        }
        if ($request->filled('delete_gallery_ids')) {
            foreach ($request->input('delete_gallery_ids') as $id) {
                $item = KegiatanGallery::find($id);
                if ($item) {
                    $this->deleteImage($item->image_url);
                    $item->delete();
                }
            }
        }

        ActivityLogger::log('kegiatan_updated', 'kegiatan', "Kegiatan diubah: {$data['judul']}");

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function togglePublish(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $kegiatan->update(['is_published' => $request->boolean('is_published')]);

        ActivityLogger::log('kegiatan_updated', 'kegiatan', "Status publish kegiatan: {$kegiatan->judul}");

        return back()->with('success', 'Status publish kegiatan diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $judul = $kegiatan->judul;
        $kegiatan->delete();

        ActivityLogger::log('kegiatan_deleted', 'kegiatan', "Kegiatan dihapus: {$judul}");

        return back()->with('success', 'Kegiatan dipindahkan ke trash.');
    }

    public function restore($id): RedirectResponse
    {
        $kegiatan = Kegiatan::withTrashed()->findOrFail($id);
        $kegiatan->restore();

        ActivityLogger::log('kegiatan_restored', 'kegiatan', "Kegiatan dipulihkan: {$kegiatan->judul}");

        return back()->with('success', 'Kegiatan berhasil dipulihkan.');
    }

    public function forceDelete($id): RedirectResponse
    {
        $kegiatan = Kegiatan::withTrashed()->findOrFail($id);
        $judul = $kegiatan->judul;

        foreach ($kegiatan->gallery as $item) {
            $this->deleteImage($item->image_url);
        }
        KegiatanGallery::where('kegiatan_id', $kegiatan->id)->delete();

        $this->deleteImage($kegiatan->gambar);
        $kegiatan->forceDelete();

        ActivityLogger::log('kegiatan_deleted', 'kegiatan', "Kegiatan dihapus permanen: {$judul}");

        return back()->with('success', 'Kegiatan dihapus permanen.');
    }

    private function parseTags(?string $tagsText): array
    {
        if (! $tagsText) {
            return [];
        }

        return collect(explode(',', $tagsText))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function storeGallery(Kegiatan $kegiatan, Request $request): void
    {
        $captions = $request->input('gallery_captions', []);
        $sort = $kegiatan->gallery()->max('sort_order') ?? 0;

        foreach ($request->file('gallery', []) as $i => $file) {
            $path = '/storage/'.$file->store('kegiatan/gallery', 'public');
            KegiatanGallery::create([
                'kegiatan_id' => $kegiatan->id,
                'image_url' => $path,
                'caption' => $captions[$i] ?? null,
                'sort_order' => ++$sort,
            ]);
        }
    }

    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = $slug;
        $i = 1;
        while (Kegiatan::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function storeImage($file): ?string
    {
        if (! $file) {
            return null;
        }

        return '/storage/'.$file->store('kegiatan', 'public');
    }

    private function deleteImage(?string $url): void
    {
        if ($url && str_starts_with($url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $url));
        }
    }
}
