@extends('layouts.public')

@section('title', 'Kegiatan')

@section('content')
<section class="pt-32 pb-16 bg-brand-950 relative overflow-hidden">
    <div class="absolute inset-0 bg-texture-dots"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-400 mb-3">Agenda</span>
        <h1 class="font-heading font-bold text-4xl sm:text-5xl text-white">Kegiatan</h1>
        <p class="mt-3 text-white/70">Agenda dan dokumentasi kegiatan {{ site_name() }}.</p>
    </div>
</section>

<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex gap-2 flex-wrap mb-10">
            <a href="{{ route('public.kegiatan.index') }}" class="rounded-lg px-4 py-2.5 text-sm font-medium transition {{ ! $kategori ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand-400' }}">Semua</a>
            @foreach ($kategoris as $k)
                <a href="{{ route('public.kegiatan.index', ['kategori' => $k]) }}" class="rounded-lg px-4 py-2.5 text-sm font-medium transition {{ $kategori === $k ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand-400' }}">{{ $k }}</a>
            @endforeach
        </div>

        @if ($kegiatan->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($kegiatan as $item)
                <a href="{{ route('public.kegiatan.show', $item->slug) }}" class="card-minimal overflow-hidden group bg-white">
                    <div class="image-zoom-container h-52">
                        @if ($item->gambar)
                            <img src="{{ $item->gambar }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-brand-500 to-brand-900 flex items-center justify-center text-white"><i class="ph ph-calendar-check text-5xl"></i></div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3 text-xs text-slate-400 mb-2">
                            <span class="flex items-center gap-1"><i class="ph ph-calendar-blank"></i> {{ $item->tanggal?->translatedFormat('d M Y') }}</span>
                            @if ($item->lokasi)
                                <span class="flex items-center gap-1"><i class="ph ph-map-pin"></i> {{ Str::limit($item->lokasi, 24) }}</span>
                            @endif
                        </div>
                        <h3 class="font-heading font-bold text-lg text-brand-900 group-hover:text-brand-600 transition line-clamp-2">{{ $item->judul }}</h3>
                        <p class="mt-2 text-sm text-slate-500 line-clamp-3">{{ Str::limit($item->ringkasan, 120) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-12">{{ $kegiatan->links() }}</div>
        @else
        <div class="text-center py-20 bg-white rounded-2xl border border-slate-200">
            <i class="ph ph-calendar-x text-6xl text-slate-300"></i>
            <h3 class="mt-4 font-heading font-bold text-xl text-slate-600">Belum ada kegiatan</h3>
            <p class="mt-2 text-sm text-slate-400">Kegiatan terbaru akan tampil di sini.</p>
        </div>
        @endif
    </div>
</section>
@endsection
