<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BeritaRequest;
use App\Models\Berita;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Berita::query();

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%'.$request->q.'%')
                    ->orWhere('ringkasan', 'like', '%'.$request->q.'%');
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

        if (! $request->filled('status') || $request->status !== 'trashed') {
            // default: tanpa trashed
        }

        return view('admin.berita.index', [
            'berita' => $query->latestFirst()->paginate(10)->withQueryString(),
            'status' => $request->status,
            'q' => $request->q,
        ]);
    }

    public function create(): View
    {
        return view('admin.berita.create');
    }

    public function store(BeritaRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['gambar']);
        $data['tags'] = $this->parseTags($request->input('tags_text'));
        $data['slug'] = $data['slug'] ?? '';
        $data['slug'] = $data['slug'] ?: Str::slug($data['judul']);
        $data['slug'] = $this->uniqueSlug($data['slug']);
        $data['gambar'] = $this->storeImage($request->file('gambar'));
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['tanggal_terbit'] = $data['tanggal_terbit'] ?: now()->toDateString();
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        Berita::create($data);

        ActivityLogger::log('berita_published', 'berita', "Berita dibuat: {$data['judul']}");

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita): View
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(BeritaRequest $request, Berita $berita): RedirectResponse
    {
        $data = $request->safe()->except(['gambar']);
        $data['tags'] = $this->parseTags($request->input('tags_text'));
        $data['slug'] = $data['slug'] ?? '';
        $data['slug'] = $data['slug'] ?: Str::slug($data['judul']);
        if ($berita->slug !== $data['slug']) {
            $data['slug'] = $this->uniqueSlug($data['slug'], $berita->id);
        }
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['updated_by'] = auth()->id();

        if ($request->hasFile('gambar')) {
            $this->deleteImage($berita->gambar);
            $data['gambar'] = $this->storeImage($request->file('gambar'));
        }

        $berita->update($data);

        ActivityLogger::log('berita_updated', 'berita', "Berita diubah: {$data['judul']}");

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function togglePublish(Request $request, Berita $berita): RedirectResponse
    {
        $berita->update(['is_published' => $request->boolean('is_published')]);

        ActivityLogger::log('berita_updated', 'berita', "Status publish berita: {$berita->judul}");

        return back()->with('success', 'Status publish berita diperbarui.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $judul = $berita->judul;
        $berita->delete();

        ActivityLogger::log('berita_deleted', 'berita', "Berita dihapus: {$judul}");

        return back()->with('success', 'Berita dipindahkan ke trash.');
    }

    public function restore($id): RedirectResponse
    {
        $berita = Berita::withTrashed()->findOrFail($id);
        $berita->restore();

        ActivityLogger::log('berita_restored', 'berita', "Berita dipulihkan: {$berita->judul}");

        return back()->with('success', 'Berita berhasil dipulihkan.');
    }

    public function forceDelete($id): RedirectResponse
    {
        $berita = Berita::withTrashed()->findOrFail($id);
        $judul = $berita->judul;
        $this->deleteImage($berita->gambar);
        $berita->forceDelete();

        ActivityLogger::log('berita_deleted', 'berita', "Berita dihapus permanen: {$judul}");

        return back()->with('success', 'Berita dihapus permanen.');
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

    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = $slug;
        $i = 1;
        while (Berita::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function storeImage($file): ?string
    {
        if (! $file) {
            return null;
        }

        return '/storage/'.$file->store('berita', 'public');
    }

    private function deleteImage(?string $url): void
    {
        if ($url && str_starts_with($url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $url));
        }
    }
}
