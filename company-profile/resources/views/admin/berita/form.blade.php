@extends('layouts.admin')

@section('title', $berita->exists ? 'Edit Berita' : 'Tulis Berita')

@section('content')
<form method="POST" action="{{ $berita->exists ? route('admin.berita.update', $berita) : route('admin.berita.store') }}"
      enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @csrf
    @if ($berita->exists) @method('PUT') @endif

    {{-- Kolom kiri: konten --}}
    <div class="lg:col-span-2 space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="judul" id="judul-input" value="{{ old('judul', $berita->judul) }}" required
                       class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none @error('judul') border-red-400 @enderror">
                @error('judul') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Slug <span class="text-xs text-slate-400">(kosongkan untuk otomatis dari judul)</span></label>
                <input type="text" name="slug" id="slug-input" value="{{ old('slug', $berita->slug) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-mono focus:ring-2 focus:ring-brand-500 outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $berita->kategori) }}" placeholder="mis. Pengumuman" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Terbit</label>
                    <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', $berita->tanggal_terbit?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan</label>
                <textarea name="ringkasan" rows="3" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Konten <span class="text-red-500">*</span></label>
                <textarea name="konten" id="konten-editor" rows="14" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none @error('konten') border-red-400 @enderror">{{ old('konten', $berita->konten) }}</textarea>
                <p class="mt-1 text-xs text-slate-400">Mendukung HTML dasar (paragraf, heading, list, gambar).</p>
                @error('konten') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tag <span class="text-xs text-slate-400">(pisahkan dengan koma)</span></label>
                <input type="text" name="tags_text" value="{{ old('tags_text', $berita->tags ? implode(', ', $berita->tags) : '') }}" placeholder="tag1, tag2, tag3" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
        </div>
    </div>

    {{-- Kolom kanan: gambar & publish --}}
    <div class="space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Utama</label>
            @if ($berita->exists && $berita->gambar)
                <img src="{{ $berita->gambar }}" alt="Preview" class="mb-3 w-full h-40 object-cover rounded-lg border border-slate-200">
            @endif
            <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold hover:file:bg-brand-100">
            <p class="mt-1 text-xs text-slate-400">JPG/PNG/WebP, maks 2MB.</p>
            @error('gambar') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <label class="flex items-center gap-3 text-sm text-slate-700">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $berita->is_published) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                Publikasikan sekarang
            </label>
            <label class="flex items-center gap-3 text-sm text-slate-700">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $berita->is_featured) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                Jadikan berita unggulan
            </label>
            <button type="submit" class="w-full rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700 transition inline-flex items-center justify-center gap-2">
                <i class="ph ph-floppy-disk"></i> {{ $berita->exists ? 'Perbarui Berita' : 'Simpan Berita' }}
            </button>
            <a href="{{ route('admin.berita.index') }}" class="block text-center text-sm text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    // Auto-slug dari judul (hanya saat field slug masih kosong / belum diedit manual)
    const judulInput = document.getElementById('judul-input')
    const slugInput = document.getElementById('slug-input')
    let slugTouched = false
    slugInput.addEventListener('input', () => { slugTouched = true })
    judulInput.addEventListener('input', () => {
        if (! slugTouched) {
            slugInput.value = judulInput.value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-')
        }
    })
</script>
@endsection
