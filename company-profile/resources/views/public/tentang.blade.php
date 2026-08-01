@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('content')
{{-- Page header --}}
<section class="pt-32 pb-16 bg-brand-950 relative overflow-hidden">
    <div class="absolute inset-0 bg-texture-dots"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-400 mb-3">Tentang Kami</span>
        <h1 class="font-heading font-bold text-4xl sm:text-5xl text-white">Profil {{ site_name() }}</h1>
        <p class="mt-3 text-white/70 max-w-xl">{{ $siteSettings->tagline }}</p>
    </div>
</section>

{{-- Sejarah --}}
@if ($siteSettings->sejarah)
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-600 mb-3">Sejarah</span>
                <h2 class="font-heading font-bold text-3xl text-brand-900 mb-6">Perjalanan Organisasi</h2>
                <div class="prose-content">{!! nl2br(e($siteSettings->sejarah)) !!}</div>
            </div>
            <div>
                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6 space-y-4">
                    @if ($siteSettings->tanggal_berdiri)
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-brand-100 flex items-center justify-center text-brand-600 shrink-0"><i class="ph ph-calendar-blank"></i></div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase">Tanggal Berdiri</p>
                                <p class="font-semibold text-brand-900">{{ $siteSettings->tanggal_berdiri->translatedFormat('d F Y') }}</p>
                            </div>
                        </div>
                    @endif
                    @if ($siteSettings->nomor_sk)
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-brand-100 flex items-center justify-center text-brand-600 shrink-0"><i class="ph ph-file-text"></i></div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase">Nomor SK</p>
                                <p class="font-semibold text-brand-900 break-words">{{ $siteSettings->nomor_sk }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Visi Misi --}}
@if ($siteSettings->visi || $siteSettings->misi)
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-600 mb-3">Arah &amp; Tujuan</span>
            <h2 class="font-heading font-bold text-3xl sm:text-4xl text-brand-900">Visi &amp; Misi</h2>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            @if ($siteSettings->visi)
                <div class="card-minimal p-8 bg-white">
                    <div class="w-12 h-12 rounded-xl bg-brand-600 text-white flex items-center justify-center mb-5"><i class="ph ph-target text-2xl"></i></div>
                    <h3 class="font-heading font-bold text-xl text-brand-900 mb-3">Visi</h3>
                    <p class="text-slate-600 leading-relaxed">{{ $siteSettings->visi }}</p>
                </div>
            @endif
            @if ($siteSettings->misi)
                <div class="card-minimal p-8 bg-white">
                    <div class="w-12 h-12 rounded-xl bg-brand-600 text-white flex items-center justify-center mb-5"><i class="ph ph-list-checks text-2xl"></i></div>
                    <h3 class="font-heading font-bold text-xl text-brand-900 mb-3">Misi</h3>
                    <div class="prose-content">{!! nl2br(e($siteSettings->misi)) !!}</div>
                </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- Video Profil --}}
@if ($videoEmbed)
<section class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-600 mb-3">Video Profil</span>
        <h2 class="font-heading font-bold text-3xl sm:text-4xl text-brand-900 mb-10">Sekilas {{ site_name() }}</h2>
        <div class="aspect-video rounded-2xl overflow-hidden shadow-2xl bg-brand-950">
            <iframe src="{{ $videoEmbed }}" title="Video Profil {{ site_name() }}" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>
</section>
@endif
@endsection
