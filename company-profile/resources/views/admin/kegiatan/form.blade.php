@extends('layouts.admin')

@section('title', $kegiatan->exists ? 'Edit Kegiatan' : 'Tambah Kegiatan')

@section('content')
<form method="POST" action="{{ $kegiatan->exists ? route('admin.kegiatan.update', $kegiatan) : route('admin.kegiatan.store') }}"
      enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @csrf
    @if ($kegiatan->exists) @method('PUT') @endif

    {{-- Kolom kiri --}}
    <div class="lg:col-span-2 space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="judul" id="judul-input" value="{{ old('judul', $kegiatan->judul) }}" required
                       class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none @error('judul') border-red-400 @enderror">
                @error('judul') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Slug <span class="text-xs text-slate-400">(kosongkan untuk otomatis)</span></label>
                <input type="text" name="slug" id="slug-input" value="{{ old('slug', $kegiatan->slug) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-mono focus:ring-2 focus:ring-brand-500 outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $kegiatan->kategori) }}" placeholder="mis. Workshop" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $kegiatan->tanggal?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $kegiatan->lokasi) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Penyelenggara</label>
                    <input type="text" name="penyelenggara" value="{{ old('penyelenggara', $kegiatan->penyelenggara) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan</label>
                <textarea name="ringkasan" rows="3" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('ringkasan', $kegiatan->ringkasan) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Konten <span class="text-red-500">*</span></label>
                <textarea name="konten" rows="14" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none @error('konten') border-red-400 @enderror">{{ old('konten', $kegiatan->konten) }}</textarea>
                @error('konten') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tag <span class="text-xs text-slate-400">(pisahkan dengan koma)</span></label>
                <input type="text" name="tags_text" value="{{ old('tags_text', $kegiatan->tags ? implode(', ', $kegiatan->tags) : '') }}" placeholder="tag1, tag2" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
        </div>

        {{-- Galeri foto --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6" x-data="galleryData(@js($kegiatan->exists ? $kegiatan->gallery->map(fn($g) => ['id' => $g->id, 'url' => $g->image_url, 'caption' => $g->caption])->toArray() : []))">
            <h3 class="font-heading font-bold text-brand-900 mb-1">Galeri Foto</h3>
            <p class="text-xs text-slate-400 mb-4">Pilih beberapa foto sekaligus (maks 2MB per foto).</p>

            <input type="file" name="gallery[]" accept="image/*" multiple @change="addFiles($event)" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold hover:file:bg-brand-100 mb-4">

            {{-- Foto existing + baru --}}
            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                <template x-for="(foto, i) in photos" :key="i">
                    <div class="relative group rounded-lg overflow-hidden border border-slate-200">
                        <img :src="foto.url ? foto.url : foto.preview" class="w-full h-24 object-cover">
                        <button type="button" @click="remove(i)" class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                            <i class="ph ph-x text-sm"></i>
                        </button>
                        <template x-if="foto.id">
                            <input type="hidden" :name="'delete_gallery_ids[]'" :value="foto.id" x-show="foto.marked">
                        </template>
                    </div>
                </template>
            </div>
            <p class="mt-2 text-xs text-slate-400" x-text="photos.filter(p => !p.id).length + ' foto baru akan ditambahkan'"></p>
        </div>
    </div>

    {{-- Kolom kanan --}}
    <div class="space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Utama</label>
            @if ($kegiatan->exists && $kegiatan->gambar)
                <img src="{{ $kegiatan->gambar }}" alt="Preview" class="mb-3 w-full h-40 object-cover rounded-lg border border-slate-200">
            @endif
            <input type="file" name="gambar" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold hover:file:bg-brand-100">
            <p class="mt-1 text-xs text-slate-400">JPG/PNG/WebP, maks 2MB.</p>
            @error('gambar') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <label class="flex items-center gap-3 text-sm text-slate-700">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $kegiatan->is_published) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                Publikasikan sekarang
            </label>
            <button type="submit" class="w-full rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700 transition inline-flex items-center justify-center gap-2">
                <i class="ph ph-floppy-disk"></i> {{ $kegiatan->exists ? 'Perbarui Kegiatan' : 'Simpan Kegiatan' }}
            </button>
            <a href="{{ route('admin.kegiatan.index') }}" class="block text-center text-sm text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    function galleryData(existing) {
        return {
            photos: existing.map(f => ({ ...f, preview: null, marked: false })),
            addFiles(event) {
                const files = Array.from(event.target.files || [])
                files.forEach(file => {
                    const reader = new FileReader()
                    reader.onload = e => this.photos.push({ id: null, url: null, preview: e.target.result, caption: '', marked: false })
                    reader.readAsDataURL(file)
                })
                event.target.value = ''
            },
            remove(i) {
                if (this.photos[i].id) {
                    this.photos[i].marked = true
                    this.photos[i].preview = null
                } else {
                    this.photos.splice(i, 1)
                }
            }
        }
    }
    // Auto-slug
    const judulInput = document.getElementById('judul-input')
    const slugInput = document.getElementById('slug-input')
    let slugTouched = false
    slugInput.addEventListener('input', () => { slugTouched = true })
    judulInput.addEventListener('input', () => {
        if (! slugTouched) {
            slugInput.value = judulInput.value.toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-')
        }
    })
</script>
@endsection
