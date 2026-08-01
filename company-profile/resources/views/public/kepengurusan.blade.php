@extends('layouts.public')

@section('title', 'Kepengurusan')

@section('content')
<section class="pt-32 pb-16 bg-brand-950 relative overflow-hidden">
    <div class="absolute inset-0 bg-texture-dots"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-400 mb-3">Struktur Organisasi</span>
        <h1 class="font-heading font-bold text-4xl sm:text-5xl text-white">Kepengurusan</h1>
        <p class="mt-3 text-white/70">Susunan pengurus {{ site_name() }} periode {{ $pengurus->first()?->periode ?: 'berjalan' }}.</p>
    </div>
</section>

<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Filter --}}
        <div class="flex flex-col lg:flex-row gap-4 mb-10">
            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('public.kepengurusan') }}" class="rounded-lg px-4 py-2.5 text-sm font-medium transition {{ ! $level ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand-400' }}">Semua</a>
                @foreach ($levels as $key => $label)
                    <a href="{{ route('public.kepengurusan', ['level' => $key]) }}" class="rounded-lg px-4 py-2.5 text-sm font-medium transition {{ $level === $key ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand-400' }}">{{ $label }}</a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('public.kepengurusan') }}" class="lg:ml-auto flex gap-3">
                <input type="text" name="wilayah" value="{{ $wilayah }}" placeholder="Cari wilayah (provinsi/kabupaten)..." class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none w-full lg:w-72">
                <button class="rounded-lg bg-brand-600 px-5 py-2.5 text-white font-semibold hover:bg-brand-700 transition">Cari</button>
            </form>
        </div>

        @if ($pengurus->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach ($pengurus as $item)
                <div class="card-minimal p-6 text-center group bg-white">
                    <div class="w-28 h-28 mx-auto rounded-full overflow-hidden bg-brand-100 ring-4 ring-brand-50 mb-4">
                        @if ($item->foto)
                            <img src="{{ $item->foto }}" alt="{{ $item->nama }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center font-heading font-bold text-3xl text-brand-600">{{ strtoupper(substr($item->nama, 0, 1)) }}</div>
                        @endif
                    </div>
                    <h3 class="font-heading font-bold text-brand-900">{{ $item->nama }}</h3>
                    <p class="text-sm text-brand-600 font-medium mt-1">{{ $item->jabatan }}</p>
                    @if ($item->departemen)
                        <p class="text-xs text-slate-500 mt-1">{{ $item->departemen }}</p>
                    @endif
                    @if ($item->wilayah)
                        <p class="text-xs text-slate-400 mt-1 flex items-center justify-center gap-1"><i class="ph ph-map-pin"></i> {{ $item->wilayah }}</p>
                    @endif
                    <div class="flex justify-center gap-2 mt-4">
                        @if ($item->facebook)<a href="{{ $item->facebook }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-brand-600 hover:text-white transition" aria-label="Facebook"><i class="ph ph-facebook-logo text-sm"></i></a>@endif
                        @if ($item->instagram)<a href="{{ $item->instagram }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-brand-600 hover:text-white transition" aria-label="Instagram"><i class="ph ph-instagram-logo text-sm"></i></a>@endif
                        @if ($item->linkedin)<a href="{{ $item->linkedin }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-brand-600 hover:text-white transition" aria-label="LinkedIn"><i class="ph ph-linkedin-logo text-sm"></i></a>@endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-12">{{ $pengurus->links() }}</div>
        @else
        <div class="text-center py-20 bg-white rounded-2xl border border-slate-200">
            <i class="ph ph-users-three text-6xl text-slate-300"></i>
            <h3 class="mt-4 font-heading font-bold text-xl text-slate-600">Belum ada data pengurus</h3>
            <p class="mt-2 text-sm text-slate-400">Data kepengurusan akan segera ditampilkan.</p>
        </div>
        @endif
    </div>
</section>
@endsection
