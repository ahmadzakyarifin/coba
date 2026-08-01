@extends('layouts.public')

@section('title', 'Kontak')

@section('content')
<section class="pt-32 pb-16 bg-brand-950 relative overflow-hidden">
    <div class="absolute inset-0 bg-texture-dots"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-400 mb-3">Hubungi Kami</span>
        <h1 class="font-heading font-bold text-4xl sm:text-5xl text-white">Kontak</h1>
        <p class="mt-3 text-white/70">Kirim pesan atau pertanyaan kepada {{ site_name() }}.</p>
    </div>
</section>

<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12">
        {{-- Form --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 flex items-center gap-2">
                    <i class="ph ph-check-circle text-lg"></i> {{ session('success') }}
                </div>
            @endif

            <h2 class="font-heading font-bold text-2xl text-brand-900 mb-6">Kirim Pesan</h2>
            <form method="POST" action="{{ route('public.kontak.store') }}" class="space-y-4">
                @csrf

                {{-- honeypot (sembunyikan dari manusia) --}}
                <div class="hidden" aria-hidden="true">
                    <label>Website</label>
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none @error('nama') border-red-400 @enderror">
                    @error('nama') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none @error('email') border-red-400 @enderror">
                    @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Subjek</label>
                    <input type="text" name="subjek" value="{{ old('subjek') }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none @error('subjek') border-red-400 @enderror">
                    @error('subjek') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Pesan <span class="text-red-500">*</span></label>
                    <textarea name="pesan" rows="5" required class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none @error('pesan') border-red-400 @enderror">{{ old('pesan') }}</textarea>
                    @error('pesan') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700 transition flex items-center justify-center gap-2">
                    <i class="ph ph-paper-plane-tilt"></i> Kirim Pesan
                </button>
            </form>
        </div>

        {{-- Info kontak --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
                <h2 class="font-heading font-bold text-2xl text-brand-900 mb-6">Informasi Kontak</h2>
                <ul class="space-y-5 text-sm">
                    @if ($siteSettings->address)
                        <li class="flex gap-4">
                            <div class="w-11 h-11 rounded-xl bg-brand-100 flex items-center justify-center text-brand-600 shrink-0"><i class="ph ph-map-pin text-xl"></i></div>
                            <div><p class="font-semibold text-slate-800">Alamat</p><p class="text-slate-500 mt-0.5">{{ $siteSettings->address }}</p></div>
                        </li>
                    @endif
                    @if ($siteSettings->contact_email)
                        <li class="flex gap-4">
                            <div class="w-11 h-11 rounded-xl bg-brand-100 flex items-center justify-center text-brand-600 shrink-0"><i class="ph ph-envelope-simple text-xl"></i></div>
                            <div><p class="font-semibold text-slate-800">Email</p><a href="mailto:{{ $siteSettings->contact_email }}" class="text-brand-600 hover:underline">{{ $siteSettings->contact_email }}</a></div>
                        </li>
                    @endif
                    @if ($siteSettings->contact_phone || $siteSettings->contact_whatsapp)
                        <li class="flex gap-4">
                            <div class="w-11 h-11 rounded-xl bg-brand-100 flex items-center justify-center text-brand-600 shrink-0"><i class="ph ph-phone text-xl"></i></div>
                            <div>
                                <p class="font-semibold text-slate-800">Telepon</p>
                                @if ($siteSettings->contact_phone)<a href="tel:{{ $siteSettings->contact_phone }}" class="text-brand-600 hover:underline block">{{ $siteSettings->contact_phone }}</a>@endif
                                @if ($siteSettings->contact_whatsapp)<a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteSettings->contact_whatsapp) }}" target="_blank" rel="noopener" class="text-green-600 hover:underline block">WhatsApp: {{ $siteSettings->contact_whatsapp }}</a>@endif
                            </div>
                        </li>
                    @endif
                </ul>
            </div>

            @if ($siteSettings->maps_embed)
                <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm bg-white">
                    {!! $siteSettings->maps_embed !!}
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
