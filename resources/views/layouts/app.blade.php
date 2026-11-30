<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $profile->class_name ?? 'WebKelas') — Portal Resmi Kelas</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">
    @php
        $className = $profile->class_name ?? 'WebKelas';
        $academicYear = $profile->academic_year ?? date('Y');
    @endphp

    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    @if (!empty($profile?->logo_path))
                        <img src="{{ asset('storage/' . $profile->logo_path) }}" alt="{{ $className }}" class="h-9 w-9 rounded-xl object-cover ring-1 ring-slate-200">
                    @else
                        <div class="h-9 w-9 rounded-xl bg-indigo-600 text-white font-bold flex items-center justify-center shadow-sm group-hover:bg-indigo-700 transition">
                            {{ strtoupper(substr($className, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <span class="font-bold text-slate-900 tracking-tight block leading-none">{{ $className }}</span>
                        <span class="text-xs text-slate-500">Angkatan {{ $academicYear }}</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1">
                    @php
                        $navItems = [
                            ['route' => 'home', 'label' => 'Beranda', 'pattern' => 'home'],
                            ['route' => 'profile', 'label' => 'Profil', 'pattern' => 'profile'],
                            ['route' => 'members', 'label' => 'Anggota', 'pattern' => 'members'],
                            ['route' => 'schedules', 'label' => 'Jadwal', 'pattern' => 'schedules'],
                            ['route' => 'announcements', 'label' => 'Pengumuman', 'pattern' => 'announcements*'],
                            ['route' => 'gallery', 'label' => 'Galeri', 'pattern' => 'gallery'],
                        ];
                    @endphp
                    @foreach ($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs($item['pattern']) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-xs">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                            Login Pengurus
                        </a>
                    @endauth

                    <button type="button" id="mobile-menu-btn" aria-label="Buka menu"
                            class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs($item['pattern']) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-2 border-t border-slate-100">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-indigo-600 hover:bg-indigo-50">
                        Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        Login Pengurus
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div>
                <span class="font-semibold text-slate-700">{{ $className }}</span> &middot; Tahun Ajaran {{ $academicYear }}
            </div>
            <div>
                Dibangun dengan Laravel &amp; Tailwind CSS
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', () => {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
