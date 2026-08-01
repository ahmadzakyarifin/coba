<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', site_name()){{ ! empty(trim($__env->yieldContent('title'))) ? ' - '.site_name() : '' }}</title>
    <meta name="description" content="{{ $siteSettings->meta_description ?: ($siteSettings->tagline ?: 'Website resmi '.site_name()) }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', site_name())">
    <meta property="og:description" content="{{ $siteSettings->meta_description ?: $siteSettings->tagline }}">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @else
        <meta property="og:image" content="{{ url(site_logo()) }}">
    @endif

    <link rel="icon" href="{{ $siteSettings->favicon_url ?: site_logo() }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Lora:ital,wght@0,400;0,500;1,400;1,500&display=swap" rel="stylesheet">

    {{-- AOS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                        quote: ['Lora', 'serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 400: '#60a5fa',
                            500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8',
                            800: '#1e40af', 900: '#1e3a8a', 950: '#172554',
                        }
                    },
                    backgroundImage: {
                        'texture-dots': "url(\"data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'%3E%3Ccircle cx='3' cy='3' r='3'/%3E%3Cg/%3E%3C/svg%3E\")",
                        'texture-grid': "url(\"data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 0h40v40H0V0zm20 20h20v20H20V20zM0 20h20v20H0V20z' fill='%23ffffff' fill-opacity='0.02' fill-rule='evenodd'/%3E%3C/svg%3E\")"
                    }
                }
            }
        }
    </script>

    {{-- Phosphor --}}
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    {{-- Alpine --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { background-color: #f8fafc; color: #334155; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
        .nav-scrolled { background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(226,232,240,0.8); box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05); }
        .card-minimal { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; transition: all .3s ease; }
        .card-minimal:hover { border-color: #94a3b8; transform: translateY(-2px); }
        .image-zoom-container { overflow: hidden; border-radius: 16px 16px 0 0; }
        .image-zoom-container img { transition: transform .7s ease; }
        .card-minimal:hover .image-zoom-container img { transform: scale(1.05); }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .prose-content { line-height: 1.8; color: #475569; }
        .prose-content h2, .prose-content h3 { font-family: 'Plus Jakarta Sans', sans-serif; color: #1e3a8a; margin-top: 1.5rem; margin-bottom: .75rem; }
        .prose-content p { margin-bottom: 1rem; }
        .prose-content img { border-radius: 12px; margin: 1rem 0; }
        .prose-content ul { list-style: disc; padding-left: 1.5rem; margin-bottom: 1rem; }
        .prose-content ol { list-style: decimal; padding-left: 1.5rem; margin-bottom: 1rem; }
        .prose-content blockquote { border-left: 4px solid #3b82f6; padding-left: 1rem; color: #64748b; font-style: italic; margin: 1rem 0; }
        .prose-content a { color: #2563eb; text-decoration: underline; }
    </style>
    @stack('styles')
</head>
<body class="font-sans" x-data="frontendData()" @scroll.window="scrolled = (window.pageYOffset > 20)">

    {{-- ===== NAVBAR ===== --}}
    <nav class="fixed top-0 inset-x-0 z-50 transition-all duration-300" :class="scrolled ? 'nav-scrolled py-2' : 'bg-transparent py-4'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ site_logo() }}" alt="{{ site_name() }} logo" class="h-11 w-11 object-contain rounded-lg">
                <span class="font-heading font-bold text-xl tracking-wide" :class="scrolled ? 'text-brand-900' : 'text-white'">
                    {{ site_name() }}
                </span>
            </a>

            <div class="hidden lg:flex items-center gap-8">
                @foreach ([
                    ['route' => 'home', 'label' => 'Beranda'],
                    ['route' => 'public.tentang', 'label' => 'Tentang'],
                    ['route' => 'public.berita.index', 'label' => 'Berita'],
                    ['route' => 'public.kegiatan.index', 'label' => 'Kegiatan'],
                    ['route' => 'public.kepengurusan', 'label' => 'Kepengurusan'],
                    ['route' => 'public.kontak', 'label' => 'Kontak'],
                ] as $item)
                    <a href="{{ route($item['route']) }}"
                       class="text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'text-white/85 hover:text-white' : 'text-slate-600 hover:text-brand-600' }}"
                       :class="scrolled ? 'text-slate-600 hover:text-brand-600' : 'text-white/85 hover:text-white'">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-brand-700 transition">
                        <i class="ph ph-squares-four"></i> Admin Panel
                    </a>
                @endauth
                <button class="lg:hidden p-2 text-slate-700" @click="mobileOpen = ! mobileOpen" aria-label="Menu">
                    <i class="ph ph-list text-2xl" :class="mobileOpen ? 'ph-x' : 'ph-list'"></i>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div x-show="mobileOpen" x-cloak class="lg:hidden bg-white border-t border-slate-100 shadow-lg" @click.outside="mobileOpen = false">
            <div class="px-4 py-3 space-y-1">
                @foreach ([
                    ['route' => 'home', 'label' => 'Beranda'],
                    ['route' => 'public.tentang', 'label' => 'Tentang'],
                    ['route' => 'public.berita.index', 'label' => 'Berita'],
                    ['route' => 'public.kegiatan.index', 'label' => 'Kegiatan'],
                    ['route' => 'public.kepengurusan', 'label' => 'Kepengurusan'],
                    ['route' => 'public.kontak', 'label' => 'Kontak'],
                ] as $item)
                    <a href="{{ route($item['route']) }}" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 hover:text-brand-600">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-white bg-brand-600 text-center">Admin Panel</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- ===== CONTENT ===== --}}
    <main>
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-brand-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-3 gap-10">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ site_logo() }}" alt="logo" class="h-10 w-10 object-contain rounded-lg bg-white/10">
                    <span class="font-heading font-bold text-lg">{{ site_name() }}</span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed">{{ $siteSettings->tagline }}</p>
                <div class="flex gap-3 mt-5">
                    @if ($siteSettings->facebook_url)
                        <a href="{{ $siteSettings->facebook_url }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center hover:bg-brand-600 transition" aria-label="Facebook"><i class="ph ph-facebook-logo"></i></a>
                    @endif
                    @if ($siteSettings->instagram_url)
                        <a href="{{ $siteSettings->instagram_url }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center hover:bg-brand-600 transition" aria-label="Instagram"><i class="ph ph-instagram-logo"></i></a>
                    @endif
                    @if ($siteSettings->youtube_url)
                        <a href="{{ $siteSettings->youtube_url }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center hover:bg-brand-600 transition" aria-label="YouTube"><i class="ph ph-youtube-logo"></i></a>
                    @endif
                    @if ($siteSettings->twitter_url)
                        <a href="{{ $siteSettings->twitter_url }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center hover:bg-brand-600 transition" aria-label="X/Twitter"><i class="ph ph-x-logo"></i></a>
                    @endif
                </div>
            </div>
            <div>
                <h4 class="font-heading font-semibold mb-4">Tautan Cepat</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a href="{{ route('public.tentang') }}" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="{{ route('public.berita.index') }}" class="hover:text-white transition">Berita</a></li>
                    <li><a href="{{ route('public.kegiatan.index') }}" class="hover:text-white transition">Kegiatan</a></li>
                    <li><a href="{{ route('public.kepengurusan') }}" class="hover:text-white transition">Kepengurusan</a></li>
                    <li><a href="{{ route('public.kontak') }}" class="hover:text-white transition">Hubungi Kami</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-heading font-semibold mb-4">Kontak</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    @if ($siteSettings->address)
                        <li class="flex gap-3"><i class="ph ph-map-pin mt-0.5 text-brand-400"></i><span>{{ $siteSettings->address }}</span></li>
                    @endif
                    @if ($siteSettings->contact_email)
                        <li class="flex gap-3"><i class="ph ph-envelope-simple mt-0.5 text-brand-400"></i><a href="mailto:{{ $siteSettings->contact_email }}" class="hover:text-white">{{ $siteSettings->contact_email }}</a></li>
                    @endif
                    @if ($siteSettings->contact_phone)
                        <li class="flex gap-3"><i class="ph ph-phone mt-0.5 text-brand-400"></i><a href="tel:{{ $siteSettings->contact_phone }}" class="hover:text-white">{{ $siteSettings->contact_phone }}</a></li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ site_name() }}. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    <script>
        function frontendData() {
            return {
                scrolled: false,
                mobileOpen: false,
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
