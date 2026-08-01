<!DOCTYPE html>
<html lang="id" class="bg-gray-50 text-gray-800">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin {{ site_name() }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], heading: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: { brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 900: '#1e3a8a', 950: '#172554' } }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .prose-content { line-height: 1.8; color: #475569; }
        .prose-content img { border-radius: 12px; margin: 1rem 0; max-width: 100%; }
        .prose-content p { margin-bottom: 1rem; }
        .prose-content ul { list-style: disc; padding-left: 1.5rem; margin-bottom: 1rem; }
        .prose-content h2, .prose-content h3 { font-family: 'Plus Jakarta Sans', sans-serif; color: #1e3a8a; margin: 1.25rem 0 .5rem; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="font-sans antialiased overflow-hidden flex h-screen" x-data="adminData()">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="w-64 bg-brand-900 text-white flex flex-col h-full shrink-0">
        <div class="h-16 flex items-center px-6 border-b border-white/10">
            <span class="font-heading font-bold text-xl tracking-wide">{{ site_name() }}<span class="text-brand-400">Admin</span></span>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 space-y-1 px-3">
            @php
                $nav = [
                    ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'ph-squares-four'],
                    ['route' => 'admin.berita.index', 'label' => 'Berita', 'icon' => 'ph-article'],
                    ['route' => 'admin.kegiatan.index', 'label' => 'Kegiatan', 'icon' => 'ph-calendar-check'],
                    ['route' => 'admin.pengurus.index', 'label' => 'Pengurus', 'icon' => 'ph-users-three'],
                    ['route' => 'admin.sliders.index', 'label' => 'Sliders', 'icon' => 'ph-image'],
                    ['route' => 'admin.kontak.index', 'label' => 'Pesan Kontak', 'icon' => 'ph-envelope-simple'],
                ];
                if (auth()->user()->isSuperAdmin()) {
                    $nav[] = ['route' => 'admin.users.index', 'label' => 'Manajemen Admin', 'icon' => 'ph-user-gear'];
                    $nav[] = ['route' => 'admin.activity-log.index', 'label' => 'Activity Log', 'icon' => 'ph-clock-counter-clockwise'];
                }
                $nav[] = ['route' => 'admin.settings.edit', 'label' => 'Pengaturan Website', 'icon' => 'ph-gear'];
            @endphp
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs($item['route'].'*') ? 'bg-brand-600 text-white shadow-sm' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="ph {{ $item['icon'] }} text-xl mr-3"></i> {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-2 py-1 mb-2">
                <div class="w-9 h-9 rounded-full bg-brand-600 flex items-center justify-center font-bold text-sm shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-white/60">{{ auth()->user()->role?->label ?? auth()->user()->role?->name }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('profile.edit') }}" class="flex-1 flex items-center justify-center px-3 py-2 rounded-lg text-white/70 hover:bg-white/10 hover:text-white text-xs transition" title="Profil">
                    <i class="ph ph-user-circle mr-1"></i> Profil
                </a>
                <a href="{{ route('home') }}" target="_blank" class="flex-1 flex items-center justify-center px-3 py-2 rounded-lg text-white/70 hover:bg-white/10 hover:text-white text-xs transition" title="Lihat Situs">
                    <i class="ph ph-globe-hemisphere-west mr-1"></i> Situs
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-3 py-2 rounded-lg text-red-300 hover:bg-red-500/20 transition text-xs">
                        <i class="ph ph-sign-out mr-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ===== MAIN ===== --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0">
            <h1 class="font-heading font-bold text-lg text-brand-900">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center gap-4">
                @if (auth()->user()->isSuperAdmin())
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-brand-50 text-brand-700 border border-brand-100">Super Admin</span>
                @else
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-600">Admin</span>
                @endif
                <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-brand-600 transition">
                    <i class="ph ph-arrow-square-out"></i> Lihat Situs
                </a>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
            @if (session('success'))
                <div class="mb-5 flex items-center justify-between gap-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" x-data="{ show: true }" x-show="show">
                    <span class="flex items-center gap-2"><i class="ph ph-check-circle text-lg"></i> {{ session('success') }}</span>
                    <button @click="show = false" class="text-green-500 hover:text-green-700"><i class="ph ph-x"></i></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" x-data="{ show: true }" x-show="show">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-semibold flex items-center gap-2"><i class="ph ph-warning-circle text-lg"></i> Terjadi kesalahan</span>
                        <button @click="show = false" class="text-red-400 hover:text-red-600"><i class="ph ph-x"></i></button>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function adminData() {
            return { sidebarOpen: true }
        }
    </script>
    @stack('scripts')
</body>
</html>
