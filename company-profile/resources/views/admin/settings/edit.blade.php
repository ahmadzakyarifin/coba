@extends('layouts.admin')

@section('title', 'Pengaturan Website')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" x-data="{ tab: 'identitas' }">
    @csrf
    @method('PUT')

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2 mb-6">
        @php
            $tabs = [
                'identitas' => ['Identitas & Logo', 'ph-identification-badge'],
                'kontak' => ['Kontak & Medsos', 'ph-address-book'],
                'video' => ['Video Profil', 'ph-video'],
                'profil' => ['Profil Organisasi', 'ph-buildings'],
                'sambutan' => ['Sambutan', 'ph-hand-waving'],
                'seo' => ['SEO', 'ph-magnifying-glass'],
            ];
        @endphp
        @foreach ($tabs as $key => [$label, $icon])
            <button type="button" @click="tab = '{{ $key }}'"
                    class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium transition border"
                    :class="tab === '{{ $key }}' ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-600 border-slate-200 hover:border-brand-400'">
                <i class="ph {{ $icon }}"></i> {{ $label }}
            </button>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 mb-6">

        {{-- ===== IDENTITAS ===== --}}
        <div x-show="tab === 'identitas'" x-cloak class="space-y-5">
            <h2 class="font-heading font-bold text-lg text-brand-900 mb-1">Identitas Situs</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Situs <span class="text-red-500">*</span></label>
                    <input type="text" name="site_name" value="{{ old('site_name', $setting->site_name) }}" required class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    @error('site_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tagline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Logo Situs</label>
                    <input type="file" name="logo" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold hover:file:bg-brand-100">
                    <p class="mt-1 text-xs text-slate-400">JPG/PNG/SVG/WebP, maks 2MB.</p>
                    @if ($setting->logo_url)
                        <img src="{{ $setting->logo_url }}" alt="Logo saat ini" class="mt-3 h-16 w-16 object-contain rounded-lg border border-slate-200 p-1">
                    @endif
                    @error('logo') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Favicon</label>
                    <input type="file" name="favicon" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold hover:file:bg-brand-100">
                    <p class="mt-1 text-xs text-slate-400">Maks 512KB.</p>
                    @if ($setting->favicon_url)
                        <img src="{{ $setting->favicon_url }}" alt="Favicon saat ini" class="mt-3 h-10 w-10 object-contain rounded-lg border border-slate-200 p-1">
                    @endif
                    @error('favicon') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Meta Description (SEO)</label>
                <textarea name="meta_description" rows="2" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('meta_description', $setting->meta_description) }}</textarea>
            </div>
        </div>

        {{-- ===== KONTAK & MEDSOS ===== --}}
        <div x-show="tab === 'kontak'" x-cloak class="space-y-5">
            <h2 class="font-heading font-bold text-lg text-brand-900 mb-1">Kontak &amp; Media Sosial</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email Kontak</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $setting->contact_email) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Telepon</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $setting->contact_phone) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">WhatsApp</label>
                    <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $setting->contact_whatsapp) }}" placeholder="08xxxxxxxxxx" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                    <textarea name="address" rows="2" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('address', $setting->address) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Embed Peta (Google Maps iframe)</label>
                    <textarea name="maps_embed" rows="3" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-mono focus:ring-2 focus:ring-brand-500 outline-none" placeholder="&lt;iframe src=&quot;https://maps.google.com/...&quot;&gt;&lt;/iframe&gt;">{{ old('maps_embed', $setting->maps_embed) }}</textarea>
                    <p class="mt-1 text-xs text-slate-400">Tempel kode iframe dari Google Maps → Bagikan → Embed peta.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1"><i class="ph ph-facebook-logo text-blue-600"></i> Facebook URL</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $setting->facebook_url) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1"><i class="ph ph-instagram-logo text-pink-600"></i> Instagram URL</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1"><i class="ph ph-youtube-logo text-red-600"></i> YouTube URL</label>
                    <input type="url" name="youtube_url" value="{{ old('youtube_url', $setting->youtube_url) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1"><i class="ph ph-x-logo"></i> X / Twitter URL</label>
                    <input type="url" name="twitter_url" value="{{ old('twitter_url', $setting->twitter_url) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>
        </div>

        {{-- ===== VIDEO PROFIL ===== --}}
        <div x-show="tab === 'video'" x-cloak class="space-y-5">
            <h2 class="font-heading font-bold text-lg text-brand-900 mb-1">Video Profil</h2>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">URL Video Profil</label>
                <input type="url" name="video_profile_url" value="{{ old('video_profile_url', $setting->video_profile_url) }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                <p class="mt-1 text-xs text-slate-400">Mendukung YouTube (watch/shorts/embed/youtu.be) dan Vimeo. Sistem otomatis mengubah menjadi embed.</p>
                @error('video_profile_url') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            @php $vid = \App\Services\VideoEmbed::embedUrl($setting->video_profile_url); @endphp
            @if ($vid)
                <div class="aspect-video max-w-2xl rounded-xl overflow-hidden border border-slate-200">
                    <iframe src="{{ $vid }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                </div>
            @endif
        </div>

        {{-- ===== PROFIL ORGANISASI ===== --}}
        <div x-show="tab === 'profil'" x-cloak class="space-y-5">
            <h2 class="font-heading font-bold text-lg text-brand-900 mb-1">Profil Organisasi</h2>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Sejarah Organisasi</label>
                <textarea name="sejarah" rows="6" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('sejarah', $setting->sejarah) }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Berdiri</label>
                    <input type="date" name="tanggal_berdiri" value="{{ old('tanggal_berdiri', $setting->tanggal_berdiri?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor SK</label>
                    <input type="text" name="nomor_sk" value="{{ old('nomor_sk', $setting->nomor_sk) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Visi</label>
                <textarea name="visi" rows="3" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('visi', $setting->visi) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Misi <span class="text-xs text-slate-400">(satu per baris)</span></label>
                <textarea name="misi" rows="5" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none" placeholder="1. ...&#10;2. ...">{{ old('misi', $setting->misi) }}</textarea>
            </div>
        </div>

        {{-- ===== SAMBUTAN ===== --}}
        <div x-show="tab === 'sambutan'" x-cloak class="space-y-5">
            <h2 class="font-heading font-bold text-lg text-brand-900 mb-1">Konten Sambutan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Judul Sambutan</label>
                    <input type="text" name="greeting_title" value="{{ old('greeting_title', $setting->greeting_title) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Subjudul</label>
                    <input type="text" name="greeting_subtitle" value="{{ old('greeting_subtitle', $setting->greeting_subtitle) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Sambutan</label>
                    <input type="date" name="greeting_date" value="{{ old('greeting_date', $setting->greeting_date?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Sambutan</label>
                    <input type="file" name="greeting_image" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold hover:file:bg-brand-100">
                    @if ($setting->greeting_image)
                        <img src="{{ $setting->greeting_image }}" alt="Gambar sambutan" class="mt-3 h-24 w-40 object-cover rounded-lg border border-slate-200">
                    @endif
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Isi Sambutan</label>
                <textarea name="greeting_content" rows="6" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('greeting_content', $setting->greeting_content) }}</textarea>
            </div>
        </div>

        {{-- ===== SEO ===== --}}
        <div x-show="tab === 'seo'" x-cloak class="space-y-5">
            <h2 class="font-heading font-bold text-lg text-brand-900 mb-1">SEO</h2>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Meta Description</label>
                <textarea name="meta_description" rows="3" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('meta_description', $setting->meta_description) }}</textarea>
                <p class="mt-1 text-xs text-slate-400">Ringkasan situs untuk hasil pencarian (disarankan 150-160 karakter).</p>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700 transition shadow">
            <i class="ph ph-floppy-disk"></i> Simpan Pengaturan
        </button>
        <span class="text-xs text-slate-400">Terakhir diperbarui: {{ $setting->updated_at?->diffForHumans() }}</span>
    </div>
</form>
@endsection
