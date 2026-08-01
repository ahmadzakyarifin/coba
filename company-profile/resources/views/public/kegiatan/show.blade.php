@extends('layouts.public')

@section('title', $kegiatan->judul)
@section('og_image', $kegiatan->gambar ? url($kegiatan->gambar) : '')

@section('content')
<section class="pt-32 pb-12 bg-brand-950 relative overflow-hidden">
    <div class="absolute inset-0 bg-texture-dots"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <a href="{{ route('public.kegiatan.index') }}" class="inline-flex items-center gap-2 text-white/60 hover:text-white text-sm mb-6 transition">
            <i class="ph ph-arrow-left"></i> Kembali ke Kegiatan
        </a>
        <div class="flex items-center gap-4 text-xs text-white/60 mb-4">
            @if ($kegiatan->kategori)
                <span class="bg-brand-500/20 text-brand-300 font-semibold px-3 py-1 rounded-full">{{ $kegiatan->kategori }}</span>
            @endif
            <span>{{ $kegiatan->tanggal?->translatedFormat('d F Y') }}</span>
        </div>
        <h1 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">{{ $kegiatan->judul }}</h1>
        <div class="mt-5 flex flex-wrap gap-4 text-sm text-white/70">
            @if ($kegiatan->lokasi)
                <span class="flex items-center gap-2"><i class="ph ph-map-pin text-brand-400"></i> {{ $kegiatan->lokasi }}</span>
            @endif
            @if ($kegiatan->penyelenggara)
                <span class="flex items-center gap-2"><i class="ph ph-users text-brand-400"></i> {{ $kegiatan->penyelenggara }}</span>
            @endif
        </div>
    </div>
</section>

<section class="py-14 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            @if ($kegiatan->gambar)
                <img src="{{ $kegiatan->gambar }}" alt="{{ $kegiatan->judul }}" class="w-full h-[420px] object-cover">
            @endif
            <div class="p-8 sm:p-12">
                @if ($kegiatan->ringkasan)
                    <p class="text-lg text-brand-800 font-medium leading-relaxed border-l-4 border-brand-500 pl-4 mb-8">{{ $kegiatan->ringkasan }}</p>
                @endif
                <div class="prose-content">{!! $kegiatan->konten !!}</div>
            </div>
        </article>

        {{-- Galeri --}}
        @if ($kegiatan->gallery->count())
        <div class="mt-14">
            <h3 class="font-heading font-bold text-2xl text-brand-900 mb-6">Dokumentasi Kegiatan</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($kegiatan->gallery as $foto)
                    <a href="{{ $foto->image_url }}" target="_blank" class="group rounded-xl overflow-hidden border border-slate-200 relative block" title="{{ $foto->caption }}">
                        <img src="{{ $foto->image_url }}" alt="{{ $foto->caption ?: $kegiatan->judul }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-500">
                        @if ($foto->caption)
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-3 text-xs text-white opacity-0 group-hover:opacity-100 transition">{{ $foto->caption }}</div>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        @if ($kegiatanLain->count())
        <div class="mt-14">
            <h3 class="font-heading font-bold text-2xl text-brand-900 mb-6">Kegiatan Lainnya</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach ($kegiatanLain as $lain)
                    <a href="{{ route('public.kegiatan.show', $lain->slug) }}" class="card-minimal overflow-hidden group bg-white">
                        <div class="p-5">
                            <div class="text-xs text-slate-400 mb-2">{{ $lain->tanggal?->translatedFormat('d M Y') }}</div>
                            <h4 class="font-heading font-bold text-brand-900 group-hover:text-brand-600 transition line-clamp-2">{{ $lain->judul }}</h4>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
