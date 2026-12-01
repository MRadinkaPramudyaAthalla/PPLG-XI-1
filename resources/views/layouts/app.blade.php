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
<body class="bg-[#f8fafc] text-slate-800 antialiased min-h-screen flex flex-col">
    @php
        $className = $profile->class_name ?? 'WebKelas';
        $academicYear = $profile->academic_year ?? date('Y');
    @endphp

    <header class="sticky top-0 z-40 bg-[#fffdf8]/95 backdrop-blur-md border-b border-[var(--joyful-border)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="joyful-focus rounded-xl flex items-center gap-3 group">
                    @if (!empty($profile?->logo_path))
                        <img src="{{ asset('storage/' . $profile->logo_path) }}" alt="{{ $className }}" class="h-10 w-10 rounded-xl object-cover ring-2 ring-white shadow-[var(--joyful-shadow)]">
                    @else
                        <div class="h-10 w-10 rounded-xl bg-[var(--joyful-gradient)] text-white font-bold flex items-center justify-center joyful-shadow group-hover:-translate-y-0.5 transition-transform" aria-label="Logo {{ $className }}">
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
                           class="joyful-focus px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs($item['pattern']) ? 'text-[#5148c9] bg-[#eef1ff] shadow-[0_3px_0_rgb(77_150_255/18%)]' : 'text-slate-600 hover:text-[#5148c9] hover:bg-white' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="joyful-focus hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold bg-[var(--joyful-indigo)] text-white hover:-translate-y-0.5 transition-transform joyful-shadow">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="joyful-focus hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-[#5148c9] bg-[#eef1ff] border border-[#dfe5f2] hover:-translate-y-0.5 transition-transform">
                            Login Pengurus
                        </a>
                    @endauth

                    <button type="button" id="mobile-menu-btn" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu"
                            class="joyful-focus md:hidden p-2.5 rounded-xl text-slate-700 bg-white border border-[var(--joyful-border)] hover:text-[#5148c9]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="mobile-menu-enter hidden md:hidden border-t border-[var(--joyful-border)] bg-[#fffdf8] px-4 py-3 space-y-1" aria-hidden="true">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="joyful-focus block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs($item['pattern']) ? 'bg-[#eef1ff] text-[#5148c9]' : 'text-slate-600 hover:bg-white hover:text-[#5148c9]' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-2 border-t border-slate-100">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="joyful-focus block px-3 py-2 rounded-xl text-sm font-semibold text-[#5148c9] hover:bg-[#eef1ff]">
                        Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="joyful-focus block px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-white">
                        Login Pengurus
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 page-enter">
        @yield('content')
    </main>

    <footer class="bg-[#fffdf8] border-t border-[var(--joyful-border)] mt-16">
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
        const mobileMenuButton = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        let mobileMenuCloseTimer;

        mobileMenuButton?.addEventListener('click', () => {
            if (!mobileMenu) {
                return;
            }

            const isOpen = mobileMenu.classList.contains('is-open');
            if (isOpen) {
                mobileMenu.classList.remove('is-open');
                mobileMenu.setAttribute('aria-hidden', 'true');
                mobileMenuCloseTimer = window.setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 180);
            } else {
                window.clearTimeout(mobileMenuCloseTimer);
                mobileMenu.classList.remove('hidden');
                mobileMenu.setAttribute('aria-hidden', 'false');
                requestAnimationFrame(() => mobileMenu.classList.add('is-open'));
            }

            mobileMenuButton.setAttribute('aria-expanded', String(!isOpen));
            mobileMenuButton.setAttribute('aria-label', isOpen ? 'Buka menu' : 'Tutup menu');
        });
    </script>
    @stack('scripts')
</body>
</html>
