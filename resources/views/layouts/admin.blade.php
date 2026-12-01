<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — WebKelas</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex">
    <aside id="admin-sidebar" class="admin-sidebar-enter lg:opacity-100 fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-200 transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 flex flex-col">
        <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <div class="h-8 w-8 rounded-lg bg-indigo-500 text-white font-bold flex items-center justify-center">WK</div>
                <span class="font-bold text-white tracking-tight">Admin Kelas</span>
            </a>
            <button type="button" id="close-sidebar-btn" class="lg:hidden text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 p-4 space-y-1 overflow-y-auto text-sm">
            @php
                $adminNav = [
                    ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'pattern' => 'admin.dashboard'],
                    ['route' => 'admin.profile.edit', 'label' => 'Profil Kelas', 'pattern' => 'admin.profile.*'],
                    ['route' => 'admin.members.index', 'label' => 'Anggota & Pengurus', 'pattern' => 'admin.members.*'],
                    ['route' => 'admin.schedules.index', 'label' => 'Jadwal Kelas', 'pattern' => 'admin.schedules.*'],
                    ['route' => 'admin.announcements.index', 'label' => 'Pengumuman', 'pattern' => 'admin.announcements.*'],
                    ['route' => 'admin.galleries.index', 'label' => 'Galeri Foto', 'pattern' => 'admin.galleries.*'],
                ];
            @endphp
            @foreach ($adminNav as $item)
                <a href="{{ route($item['route']) }}"
                   class="block px-3.5 py-2.5 rounded-lg font-medium transition {{ request()->routeIs($item['pattern']) ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-slate-800 space-y-2">
            <a href="{{ route('home') }}" class="block w-full text-center px-3 py-2 rounded-lg text-xs font-semibold bg-slate-800 text-slate-200 hover:bg-slate-700 transition">
                Lihat Halaman Publik
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full px-3 py-2 rounded-lg text-xs font-semibold text-rose-300 hover:bg-rose-950/60 transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button type="button" id="open-sidebar-btn" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg font-bold text-slate-900">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="text-sm text-slate-600">
                Halo, <span class="font-semibold text-slate-900">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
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
        const sidebar = document.getElementById('admin-sidebar');
        document.getElementById('open-sidebar-btn')?.addEventListener('click', () => {
            sidebar?.classList.remove('-translate-x-full');
            sidebar?.classList.add('is-open');
        });
        document.getElementById('close-sidebar-btn')?.addEventListener('click', () => {
            sidebar?.classList.remove('is-open');
            sidebar?.classList.add('-translate-x-full');
        });
    </script>
</body>
</html>
