@extends('layouts.admin')

@section('title', $slider->exists ? 'Edit Slider' : 'Tambah Slider')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ $slider->exists ? route('admin.sliders.update', $slider) : route('admin.sliders.store') }}"
          enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-5">
        @csrf
        @if ($slider->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Judul <span class="text-red-500">*</span></label>
            <input type="text" name="title" value="{{ old('title', $slider->title) }}" required class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none @error('title') border-red-400 @enderror">
            @error('title') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Subjudul</label>
            <textarea name="subtitle" rows="2" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('subtitle', $slider->subtitle) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tag</label>
                <input type="text" name="tag" value="{{ old('tag', $slider->tag) }}" placeholder="mis. Acara Utama" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Event</label>
                <input type="date" name="event_date" value="{{ old('event_date', $slider->event_date?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $slider->location) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $slider->sort_order) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Link Tujuan</label>
            <input type="url" name="link_url" value="{{ old('link_url', $slider->link_url) }}" placeholder="https://..." class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Gambar <span class="text-red-500">*</span></label>
            @if ($slider->exists && $slider->image_url)
                <img src="{{ $slider->image_url }}" alt="Preview" class="mb-3 h-40 w-full object-cover rounded-lg border border-slate-200">
            @endif
            <input type="file" name="image" accept="image/*" {{ $slider->exists ? '' : 'required' }} class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold hover:file:bg-brand-100">
            <p class="mt-1 text-xs text-slate-400">JPG/PNG/WebP, maks 2MB. Disarankan lebar 1920px.</p>
            @error('image') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-3 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slider->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            Aktif (tampil di beranda)
        </label>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-6 py-2.5 font-semibold text-white hover:bg-brand-700 transition">
                <i class="ph ph-floppy-disk"></i> {{ $slider->exists ? 'Perbarui' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.sliders.index') }}" class="text-sm text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </form>
</div>
@endsection
