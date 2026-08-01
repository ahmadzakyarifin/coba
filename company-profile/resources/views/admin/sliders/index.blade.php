@extends('layouts.admin')

@section('title', 'Sliders')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-slate-500">Kelola banner beranda. Slider aktif tampil di halaman utama.</p>
    <a href="{{ route('admin.sliders.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 transition">
        <i class="ph ph-plus"></i> Tambah Slider
    </a>
</div>

@if ($sliders->count())
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @foreach ($sliders as $slider)
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden {{ $slider->trashed() ? 'opacity-60' : '' }}">
            <div class="relative h-44">
                <img src="{{ $slider->image_url }}" alt="{{ $slider->title }}" class="w-full h-full object-cover">
                <div class="absolute top-3 left-3 flex gap-2">
                    @if ($slider->trashed())
                        <span class="text-xs font-semibold bg-red-500 text-white px-2.5 py-1 rounded-full">Trash</span>
                    @else
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $slider->is_active ? 'bg-green-500 text-white' : 'bg-slate-500 text-white' }}">
                            {{ $slider->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span class="text-xs font-semibold bg-brand-600 text-white px-2.5 py-1 rounded-full">Urutan {{ $slider->sort_order }}</span>
                    @endif
                </div>
            </div>
            <div class="p-5">
                <h3 class="font-heading font-bold text-brand-900">{{ $slider->title }}</h3>
                @if ($slider->subtitle)
                    <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ $slider->subtitle }}</p>
                @endif
                <div class="flex items-center gap-3 text-xs text-slate-400 mt-3">
                    @if ($slider->event_date)
                        <span class="flex items-center gap-1"><i class="ph ph-calendar-blank"></i> {{ $slider->event_date->translatedFormat('d M Y') }}</span>
                    @endif
                    @if ($slider->location)
                        <span class="flex items-center gap-1"><i class="ph ph-map-pin"></i> {{ $slider->location }}</span>
                    @endif
                </div>

                @if ($slider->trashed())
                    <div class="flex gap-2 mt-4">
                        <form method="POST" action="{{ route('admin.sliders.restore', $slider->id) }}" class="flex-1">
                            @csrf @method('PATCH')
                            <button class="w-full rounded-lg bg-emerald-600 text-white text-sm font-semibold py-2 hover:bg-emerald-700 transition">Pulihkan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.sliders.force-delete', $slider->id) }}" onsubmit="return confirm('Hapus permanen slider ini?')" class="flex-1">
                            @csrf @method('DELETE')
                            <button class="w-full rounded-lg bg-red-500 text-white text-sm font-semibold py-2 hover:bg-red-600 transition">Hapus Permanen</button>
                        </form>
                    </div>
                @else
                    <div class="flex flex-wrap gap-2 mt-4">
                        <a href="{{ route('admin.sliders.edit', $slider) }}" class="flex-1 text-center rounded-lg bg-slate-100 text-slate-700 text-sm font-semibold py-2 hover:bg-slate-200 transition">
                            <i class="ph ph-pencil-simple mr-1"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.sliders.toggle', $slider) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="is_active" value="{{ $slider->is_active ? 0 : 1 }}">
                            <button class="rounded-lg bg-amber-100 text-amber-700 text-sm font-semibold px-3 py-2 hover:bg-amber-200 transition">
                                <i class="ph {{ $slider->is_active ? 'ph-eye-slash' : 'ph-eye' }}"></i>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.sliders.destroy', $slider) }}" onsubmit="return confirm('Hapus slider ini?')">
                            @csrf @method('DELETE')
                            <button class="rounded-lg bg-red-50 text-red-600 text-sm font-semibold px-3 py-2 hover:bg-red-100 transition">
                                <i class="ph ph-trash"></i>
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>
@else
<div class="text-center py-20 bg-white rounded-xl border border-slate-200">
    <i class="ph ph-image text-6xl text-slate-300"></i>
    <h3 class="mt-4 font-heading font-bold text-xl text-slate-600">Belum ada slider</h3>
    <p class="mt-2 text-sm text-slate-400">Tambahkan slider pertama untuk banner beranda.</p>
    <a href="{{ route('admin.sliders.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 transition">
        <i class="ph ph-plus"></i> Tambah Slider
    </a>
</div>
@endif
@endsection
