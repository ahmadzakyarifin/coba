@extends('layouts.public')

@section('title', $berita->judul)
@section('og_image', $berita->gambar ? url($berita->gambar) : '')

@section('content')
<section class="pt-32 pb-12 bg-brand-950 relative overflow-hidden">
    <div class="absolute inset-0 bg-texture-dots"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <a href="{{ route('public.berita.index') }}" class="inline-flex items-center gap-2 text-white/60 hover:text-white text-sm mb-6 transition">
            <i class="ph ph-arrow-left"></i> Kembali ke Berita
        </a>
        <div class="flex items-center gap-4 text-xs text-white/60 mb-4">
            @if ($berita->kategori)
                <span class="bg-brand-500/20 text-brand-300 font-semibold px-3 py-1 rounded-full">{{ $berita->kategori }}</span>
            @endif
            <span>{{ $berita->tanggal_terbit?->translatedFormat('d F Y') }}</span>
            <span class="flex items-center gap-1"><i class="ph ph-eye"></i> {{ number_format($berita->views) }}x dibaca</span>
        </div>
        <h1 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">{{ $berita->judul }}</h1>
    </div>
</section>

<section class="py-14 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            @if ($berita->gambar)
                <img src="{{ $berita->gambar }}" alt="{{ $berita->judul }}" class="w-full h-[420px] object-cover">
            @endif
            <div class="p-8 sm:p-12">
                @if ($berita->ringkasan)
                    <p class="text-lg text-brand-800 font-medium leading-relaxed border-l-4 border-brand-500 pl-4 mb-8">{{ $berita->ringkasan }}</p>
                @endif
                <div class="prose-content">{!! $berita->konten !!}</div>

                @if ($berita->tags)
                    <div class="flex flex-wrap gap-2 mt-10 pt-6 border-t border-slate-100">
                        @foreach ($berita->tags as $tag)
                            <span class="text-xs bg-slate-100 text-slate-500 px-3 py-1.5 rounded-full">#{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </article>

        @if ($beritaLain->count())
        <div class="mt-14">
            <h3 class="font-heading font-bold text-2xl text-brand-900 mb-6">Berita Lainnya</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach ($beritaLain as $lain)
                    <a href="{{ route('public.berita.show', $lain->slug) }}" class="card-minimal overflow-hidden group bg-white">
                        <div class="p-5">
                            <div class="text-xs text-slate-400 mb-2">{{ $lain->tanggal_terbit?->translatedFormat('d M Y') }}</div>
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
