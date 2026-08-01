@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
{{-- ===== HERO SLIDER ===== --}}
@if ($sliders->count())
<section class="relative h-[85vh] min-h-[560px] overflow-hidden">
    <div x-data="sliderData(@js($sliders->map(fn($s) => ['image' => $s->image_url, 'title' => $s->title, 'subtitle' => $s->subtitle, 'tag' => $s->tag, 'date' => $s->event_date?->translatedFormat('d F Y'), 'location' => $s->location, 'link' => $s->link_url])->toArray()))">
        <template x-for="(slide, i) in slides" :key="i">
            <div x-show="i === active" x-cloak class="absolute inset-0 transition-opacity duration-700">
                <img :src="slide.image" :alt="slide.title" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-brand-950/90 via-brand-900/60 to-transparent"></div>
                <div class="absolute inset-0 flex items-center">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                        <div class="max-w-2xl">
                            <template x-if="slide.tag">
                                <span class="inline-block bg-brand-500/90 text-white text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full mb-4" x-text="slide.tag"></span>
                            </template>
                            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight" x-text="slide.title"></h1>
                            <template x-if="slide.subtitle">
                                <p class="mt-4 text-lg text-white/80 leading-relaxed" x-text="slide.subtitle"></p>
                            </template>
                            <div class="mt-6 flex flex-wrap gap-3 text-sm text-white/70">
                                <template x-if="slide.date">
                                    <span class="flex items-center gap-1.5"><i class="ph ph-calendar-blank"></i> <span x-text="slide.date"></span></span>
                                </template>
                                <template x-if="slide.location">
                                    <span class="flex items-center gap-1.5"><i class="ph ph-map-pin"></i> <span x-text="slide.location"></span></span>
                                </template>
                            </div>
                            <template x-if="slide.link">
                                <a :href="slide.link" class="mt-8 inline-flex items-center gap-2 rounded-lg bg-brand-600 px-6 py-3 font-semibold text-white shadow-lg hover:bg-brand-700 transition">
                                    Selengkapnya <i class="ph ph-arrow-right"></i>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- dots --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-2 z-10">
            <template x-for="(slide, i) in slides" :key="i">
                <button @click="active = i" class="h-2 rounded-full transition-all" :class="active === i ? 'w-8 bg-brand-500' : 'w-2 bg-white/50 hover:bg-white'" :aria-label="'Slide ' + (i+1)"></button>
            </template>
        </div>
    </div>
</section>
@else
<section class="relative h-[60vh] min-h-[420px] bg-brand-950 flex items-center">
    <div class="absolute inset-0 bg-texture-dots"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative">
        <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white leading-tight">{{ $siteSettings->greeting_title ?: site_name() }}</h1>
        <p class="mt-4 text-lg text-white/80 max-w-xl">{{ $siteSettings->tagline }}</p>
    </div>
</section>
@endif

{{-- ===== SAMBUTAN ===== --}}
@if ($siteSettings->greeting_title || $siteSettings->greeting_content)
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div data-aos="fade-right">
            <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-600 mb-3">Sambutan</span>
            <h2 class="font-heading font-bold text-3xl sm:text-4xl text-brand-900">{{ $siteSettings->greeting_title }}</h2>
            @if ($siteSettings->greeting_subtitle)
                <p class="mt-2 text-brand-500 font-medium">{{ $siteSettings->greeting_subtitle }}</p>
            @endif
            <div class="mt-6 prose-content">{!! nl2br(e($siteSettings->greeting_content)) !!}</div>
            @if ($siteSettings->greeting_date)
                <p class="mt-6 text-sm text-slate-400">{{ $siteSettings->greeting_date->translatedFormat('d F Y') }}</p>
            @endif
        </div>
        @if ($siteSettings->greeting_image)
            <div class="relative" data-aos="fade-left">
                <div class="absolute -top-4 -left-4 w-full h-full rounded-2xl bg-brand-100"></div>
                <img src="{{ $siteSettings->greeting_image }}" alt="Sambutan" class="relative rounded-2xl shadow-xl w-full h-[420px] object-cover">
            </div>
        @endif
    </div>
</section>
@endif

{{-- ===== VIDEO PROFIL ===== --}}
@if ($videoEmbed)
<section class="py-20 bg-slate-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-600 mb-3">Video Profil</span>
        <h2 class="font-heading font-bold text-3xl sm:text-4xl text-brand-900 mb-10">Kenali Kami Lebih Dekat</h2>
        <div class="aspect-video rounded-2xl overflow-hidden shadow-2xl bg-brand-950">
            <iframe src="{{ $videoEmbed }}" title="Video Profil {{ site_name() }}" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>
</section>
@endif

{{-- ===== BERITA UNGGULAN ===== --}}
@if ($beritaUnggulan->count())
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-600 mb-3">Berita Unggulan</span>
                <h2 class="font-heading font-bold text-3xl sm:text-4xl text-brand-900">Sorotan Terbaru</h2>
            </div>
            <a href="{{ route('public.berita.index') }}" class="hidden sm:inline-flex items-center gap-2 text-brand-600 font-semibold hover:gap-3 transition-all">
                Semua Berita <i class="ph ph-arrow-right"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($beritaUnggulan as $berita)
                <a href="{{ route('public.berita.show', $berita->slug) }}" class="card-minimal overflow-hidden group">
                    <div class="image-zoom-container h-52">
                        @if ($berita->gambar)
                            <img src="{{ $berita->gambar }}" alt="{{ $berita->judul }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-brand-500 to-brand-900 flex items-center justify-center text-white">
                                <i class="ph ph-newspaper text-5xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3 text-xs text-slate-400 mb-2">
                            @if ($berita->kategori)
                                <span class="font-semibold text-brand-600">{{ $berita->kategori }}</span>
                            @endif
                            <span>{{ $berita->tanggal_terbit?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-brand-900 group-hover:text-brand-600 transition line-clamp-2">{{ $berita->judul }}</h3>
                        <p class="mt-2 text-sm text-slate-500 line-clamp-3">{{ Str::limit($berita->ringkasan, 120) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===== KEGIATAN TERBARU ===== --}}
@if ($kegiatanTerbaru->count())
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-600 mb-3">Kegiatan</span>
                <h2 class="font-heading font-bold text-3xl sm:text-4xl text-brand-900">Agenda &amp; Kegiatan</h2>
            </div>
            <a href="{{ route('public.kegiatan.index') }}" class="hidden sm:inline-flex items-center gap-2 text-brand-600 font-semibold hover:gap-3 transition-all">
                Semua Kegiatan <i class="ph ph-arrow-right"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($kegiatanTerbaru as $kegiatan)
                <a href="{{ route('public.kegiatan.show', $kegiatan->slug) }}" class="card-minimal overflow-hidden group">
                    <div class="image-zoom-container h-52">
                        @if ($kegiatan->gambar)
                            <img src="{{ $kegiatan->gambar }}" alt="{{ $kegiatan->judul }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-brand-500 to-brand-900 flex items-center justify-center text-white">
                                <i class="ph ph-calendar-check text-5xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3 text-xs text-slate-400 mb-2">
                            <span class="flex items-center gap-1"><i class="ph ph-calendar-blank"></i> {{ $kegiatan->tanggal?->translatedFormat('d M Y') }}</span>
                            @if ($kegiatan->lokasi)
                                <span class="flex items-center gap-1"><i class="ph ph-map-pin"></i> {{ Str::limit($kegiatan->lokasi, 20) }}</span>
                            @endif
                        </div>
                        <h3 class="font-heading font-bold text-lg text-brand-900 group-hover:text-brand-600 transition line-clamp-2">{{ $kegiatan->judul }}</h3>
                        <p class="mt-2 text-sm text-slate-500 line-clamp-3">{{ Str::limit($kegiatan->ringkasan, 120) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===== PENGURUS INTI ===== --}}
@if ($pengurusInti->count())
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-block text-xs font-semibold uppercase tracking-widest text-brand-600 mb-3">Kepengurusan</span>
            <h2 class="font-heading font-bold text-3xl sm:text-4xl text-brand-900">Pimpinan {{ site_name() }}</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach ($pengurusInti as $pengurus)
                <div class="card-minimal p-6 text-center group">
                    <div class="w-28 h-28 mx-auto rounded-full overflow-hidden bg-brand-100 ring-4 ring-brand-50 mb-4">
                        @if ($pengurus->foto)
                            <img src="{{ $pengurus->foto }}" alt="{{ $pengurus->nama }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center font-heading font-bold text-3xl text-brand-600">
                                {{ strtoupper(substr($pengurus->nama, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <h3 class="font-heading font-bold text-brand-900">{{ $pengurus->nama }}</h3>
                    <p class="text-sm text-brand-600 font-medium mt-1">{{ $pengurus->jabatan }}</p>
                    @if ($pengurus->periode)
                        <p class="text-xs text-slate-400 mt-2">{{ $pengurus->periode }}</p>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('public.kepengurusan') }}" class="inline-flex items-center gap-2 rounded-lg border-2 border-brand-600 px-6 py-3 font-semibold text-brand-600 hover:bg-brand-600 hover:text-white transition">
                Lihat Seluruh Pengurus <i class="ph ph-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif
@endsection

@section('scripts')
<script>
    function sliderData(slides) {
        return {
            slides,
            active: 0,
            timer: null,
            init() {
                if (this.slides.length > 1) {
                    this.timer = setInterval(() => {
                        this.active = (this.active + 1) % this.slides.length
                    }, 6000)
                }
            },
            destroy() { clearInterval(this.timer) }
        }
    }
</script>
@endsection
