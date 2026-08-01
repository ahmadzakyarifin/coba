@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
{{-- Stat cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mb-8">
    @php
        $stats = [
            ['label' => 'Berita', 'value' => $totalBerita, 'icon' => 'ph-article', 'color' => 'bg-blue-50 text-blue-600'],
            ['label' => 'Kegiatan', 'value' => $totalKegiatan, 'icon' => 'ph-calendar-check', 'color' => 'bg-emerald-50 text-emerald-600'],
            ['label' => 'Pengurus', 'value' => $totalPengurus, 'icon' => 'ph-users-three', 'color' => 'bg-amber-50 text-amber-600'],
            ['label' => 'Sliders', 'value' => $totalSlider, 'icon' => 'ph-image', 'color' => 'bg-purple-50 text-purple-600'],
            ['label' => 'Pesan Masuk', 'value' => $totalPesan, 'icon' => 'ph-envelope-simple', 'color' => 'bg-rose-50 text-rose-600'],
        ];
    @endphp
    @foreach ($stats as $s)
        <a href="{{ route('admin.' . match($s['label']) {
            'Berita' => 'berita', 'Kegiatan' => 'kegiatan', 'Pengurus' => 'pengurus',
            'Sliders' => 'sliders', 'Pesan Masuk' => 'kontak',
        } . '.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">{{ $s['label'] }}</p>
                    <p class="mt-1 text-3xl font-heading font-bold text-brand-900">{{ $s['value'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl flex items-center justify-center {{ $s['color'] }} group-hover:scale-110 transition">
                    <i class="ph {{ $s['icon'] }} text-2xl"></i>
                </div>
            </div>
        </a>
    @endforeach
</div>

{{-- Pesan belum dibaca banner --}}
@if ($pesanBelumDibaca > 0)
<a href="{{ route('admin.kontak.index', ['filter' => 'unread']) }}" class="mb-8 flex items-center justify-between gap-4 rounded-xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800 hover:bg-amber-100 transition">
    <span class="flex items-center gap-3"><i class="ph ph-envelope-open text-xl"></i> <strong>{{ $pesanBelumDibaca }} pesan</strong> belum dibaca</span>
    <span class="inline-flex items-center gap-1 font-semibold">Lihat <i class="ph ph-arrow-right"></i></span>
</a>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Berita terbaru --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-heading font-bold text-brand-900">Berita Terbaru</h2>
            <a href="{{ route('admin.berita.index') }}" class="text-xs text-brand-600 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($beritaTerbaru as $berita)
                <a href="{{ route('admin.berita.edit', $berita) }}" class="flex items-center gap-4 px-5 py-3.5 hover:bg-slate-50 transition">
                    <div class="w-12 h-12 rounded-lg bg-slate-100 overflow-hidden shrink-0">
                        @if ($berita->gambar)
                            <img src="{{ $berita->gambar }}" alt="" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300"><i class="ph ph-article"></i></div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-700 truncate">{{ $berita->judul }}</p>
                        <p class="text-xs text-slate-400">{{ $berita->tanggal_terbit?->translatedFormat('d M Y') }} · {{ $berita->is_published ? 'Terbit' : 'Draft' }}</p>
                    </div>
                </a>
            @empty
                <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada berita.</p>
            @endforelse
        </div>
    </div>

    {{-- Kegiatan terbaru --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-heading font-bold text-brand-900">Kegiatan Terbaru</h2>
            <a href="{{ route('admin.kegiatan.index') }}" class="text-xs text-brand-600 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($kegiatanTerbaru as $kegiatan)
                <a href="{{ route('admin.kegiatan.edit', $kegiatan) }}" class="flex items-center gap-4 px-5 py-3.5 hover:bg-slate-50 transition">
                    <div class="w-12 h-12 rounded-lg bg-slate-100 overflow-hidden shrink-0">
                        @if ($kegiatan->gambar)
                            <img src="{{ $kegiatan->gambar }}" alt="" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300"><i class="ph ph-calendar-check"></i></div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-700 truncate">{{ $kegiatan->judul }}</p>
                        <p class="text-xs text-slate-400">{{ $kegiatan->tanggal?->translatedFormat('d M Y') }} · {{ $kegiatan->is_published ? 'Terbit' : 'Draft' }}</p>
                    </div>
                </a>
            @empty
                <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada kegiatan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
