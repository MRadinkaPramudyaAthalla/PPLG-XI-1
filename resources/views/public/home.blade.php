@extends('layouts.app')

@section('title', ($profile->class_name ?? 'WebKelas') . ' — Beranda')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 relative z-10">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-indigo-100 backdrop-blur mb-5">
                Tahun Ajaran {{ $profile->academic_year ?? date('Y') }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                {{ $profile->class_name ?? 'Portal Resmi Kelas' }}
            </h1>
            <p class="mt-4 text-lg sm:text-xl text-indigo-100 leading-relaxed">
                {{ $profile->motto ?? 'Solid, Kreatif, dan Terus Bertumbuh Bersama.' }}
            </p>
            @if (!empty($profile?->description))
                <p class="mt-3 text-sm sm:text-base text-indigo-200/90 max-w-2xl">
                    {{ $profile->description }}
                </p>
            @endif

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('schedules') }}" class="px-5 py-2.5 rounded-xl bg-white text-indigo-700 font-semibold text-sm hover:bg-indigo-50 transition shadow-sm">
                    Lihat Jadwal Kelas
                </a>
                <a href="{{ route('members') }}" class="px-5 py-2.5 rounded-xl bg-white/15 text-white font-semibold text-sm hover:bg-white/25 transition backdrop-blur">
                    Direktori Anggota ({{ $stats['members'] }})
                </a>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Anggota Kelas</p>
            <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['members'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Sesi Jadwal</p>
            <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['schedules'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengumuman Aktif</p>
            <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['announcements'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Foto Dokumentasi</p>
            <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['galleries'] }}</p>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900">Pengumuman Terbaru</h2>
            <a href="{{ route('announcements') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Lihat Semua &rarr;</a>
        </div>

        <div class="space-y-4">
            @forelse ($announcements as $item)
                <a href="{{ route('announcements.show', $item->slug) }}"
                   class="block bg-white rounded-2xl border border-slate-200 p-5 hover:border-indigo-300 hover:shadow-sm transition">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        @if ($item->is_pinned)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Disematkan</span>
                        @endif
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $item->category }}</span>
                        <span class="text-xs text-slate-400 ml-auto">{{ optional($item->published_at)->format('d M Y') }}</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">{{ $item->title }}</h3>
                    <p class="mt-1.5 text-sm text-slate-600 line-clamp-2">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 140) }}</p>
                </a>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                    Belum ada pengumuman yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>

    <div class="space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900">Jadwal Hari Ini ({{ $todayName }})</h2>
            <a href="{{ route('schedules') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Lengkap &rarr;</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 overflow-hidden">
            @forelse ($todaySchedules as $schedule)
                <div class="p-4">
                    <div class="flex items-center justify-between text-xs font-semibold text-indigo-600">
                        <span>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</span>
                        @if ($schedule->room)
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600">{{ $schedule->room }}</span>
                        @endif
                    </div>
                    <p class="mt-1 font-bold text-slate-900 text-sm">{{ $schedule->subject }}</p>
                    @if ($schedule->lecturer)
                        <p class="text-xs text-slate-500 mt-0.5">{{ $schedule->lecturer }}</p>
                    @endif
                </div>
            @empty
                <div class="p-6 text-center text-sm text-slate-500">
                    Tidak ada jadwal pelajaran/kuliah untuk hari {{ $todayName }}.
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-slate-900">Dokumentasi Terbaru</h2>
        <a href="{{ route('gallery') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Buka Galeri &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse ($galleries as $photo)
            <a href="{{ route('gallery') }}" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition">
                <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                    <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <div class="p-3.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-indigo-600">{{ $photo->album }}</span>
                    <h3 class="font-bold text-slate-900 text-sm mt-0.5 truncate">{{ $photo->title }}</h3>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                Belum ada foto dokumentasi di galeri.
            </div>
        @endforelse
    </div>
</section>
@endsection
