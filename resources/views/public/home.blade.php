@extends('layouts.app')

@section('title', ($profile->class_name ?? 'WebKelas') . ' — Beranda')

@section('content')
<section class="relative overflow-hidden bg-[var(--joyful-gradient)] text-white">
    <div aria-hidden="true" class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-white/20 shadow-[18px_24px_0_rgba(85,196,165,.24)] -rotate-12"></div>
    <div aria-hidden="true" class="absolute right-[18%] bottom-[-4.5rem] h-32 w-32 rounded-[2rem] border-[10px] border-white/25 rotate-12 shadow-[10px_14px_0_rgba(77,150,255,.22)]"></div>
    <svg aria-hidden="true" class="absolute right-6 top-8 h-20 w-20 text-white/20 sm:right-16 sm:top-12 sm:h-28 sm:w-28" viewBox="0 0 100 100" fill="none">
        <path d="M50 8 78 24v32L50 72 22 56V24L50 8Z" fill="currentColor"/>
        <path d="m22 24 28 16 28-16M50 40v32" stroke="white" stroke-opacity=".55" stroke-width="5"/>
    </svg>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 relative z-10">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur border border-white/30 mb-5">
                Tahun Ajaran {{ $profile->academic_year ?? date('Y') }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                {{ $profile->class_name ?? 'Portal Resmi Kelas' }}
            </h1>
            <p class="mt-4 text-lg sm:text-xl text-white/90 leading-relaxed">
                {{ $profile->motto ?? 'Solid, Kreatif, dan Terus Bertumbuh Bersama.' }}
            </p>
            @if (!empty($profile?->description))
                <p class="mt-3 text-sm sm:text-base text-white/80 max-w-2xl">
                    {{ $profile->description }}
                </p>
            @endif

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('schedules') }}" class="joyful-focus px-5 py-3 rounded-2xl bg-white text-[#5148c9] font-bold text-sm hover:-translate-y-1 transition-transform shadow-[0_7px_0_rgba(77,150,255,.24)]">
                    Lihat Jadwal Kelas
                </a>
                <a href="{{ route('members') }}" class="joyful-focus px-5 py-3 rounded-2xl bg-white/15 text-white font-bold text-sm hover:-translate-y-1 transition-transform border border-white/30 backdrop-blur">
                    Direktori Anggota ({{ $stats['members'] }})
                </a>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="joyful-surface joyful-shadow p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Anggota Kelas</p>
            <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#5148c9]">{{ $stats['members'] }}</p>
        </div>
        <div class="joyful-surface p-5 shadow-[0_6px_0_rgb(85_196_165/16%)]">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Sesi Jadwal</p>
            <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#26967c]">{{ $stats['schedules'] }}</p>
        </div>
        <div class="joyful-surface p-5 shadow-[0_6px_0_rgb(255_217_106/38%)]">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengumuman Aktif</p>
            <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#9a7310]">{{ $stats['announcements'] }}</p>
        </div>
        <div class="joyful-surface p-5 shadow-[0_6px_0_rgb(255_158_145/28%)]">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Foto Dokumentasi</p>
            <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#c86d61]">{{ $stats['galleries'] }}</p>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900">Pengumuman Terbaru</h2>
            <a href="{{ route('announcements') }}" class="joyful-focus rounded-lg text-sm font-bold text-[#5148c9] hover:text-[#3f95f4]">Lihat Semua &rarr;</a>
        </div>

        <div class="space-y-4">
            @forelse ($announcements as $item)
                <a href="{{ route('announcements.show', $item->slug) }}"
                   class="joyful-focus block joyful-surface p-5 hover:-translate-y-0.5 hover:border-[#aeb8ff] hover:joyful-shadow transition-transform">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        @if ($item->is_pinned)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#fff0af] text-[#7d6213]">Disematkan</span>
                        @endif
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#eef1ff] text-[#5148c9]">{{ $item->category }}</span>
                        <span class="text-xs text-slate-400 ml-auto">{{ optional($item->published_at)->format('d M Y') }}</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">{{ $item->title }}</h3>
                    <p class="mt-1.5 text-sm text-slate-600 line-clamp-2">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 140) }}</p>
                </a>
            @empty
                <div class="joyful-surface p-8 text-center">
                    <svg aria-hidden="true" class="mx-auto mb-3 h-10 w-10 text-[#7f91dc]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M7 8h10M7 12h7M7 16h5"/></svg>
                    <p class="text-sm font-semibold text-slate-500">Belum ada pengumuman yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900">Jadwal Hari Ini ({{ $todayName }})</h2>
            <a href="{{ route('schedules') }}" class="joyful-focus rounded-lg text-sm font-bold text-[#5148c9] hover:text-[#3f95f4]">Lengkap &rarr;</a>
        </div>

        <div class="joyful-surface divide-y divide-slate-100 overflow-hidden">
            @forelse ($todaySchedules as $schedule)
                <div class="p-4">
                    <div class="flex items-center justify-between text-xs font-bold text-[#5148c9]">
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
                <div class="p-6 text-center">
                    <svg aria-hidden="true" class="mx-auto mb-3 h-10 w-10 text-[#55c4a5]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4M17 3v4M3 10h18M8 14h3M8 17h7"/></svg>
                    <p class="text-sm font-semibold text-slate-500">Tidak ada jadwal pelajaran/kuliah untuk hari {{ $todayName }}.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-slate-900">Dokumentasi Terbaru</h2>
        <a href="{{ route('gallery') }}" class="joyful-focus rounded-lg text-sm font-bold text-[#5148c9] hover:text-[#3f95f4]">Buka Galeri &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse ($galleries as $photo)
            <a href="{{ route('gallery') }}" class="joyful-focus group joyful-surface overflow-hidden hover:-translate-y-1 hover:joyful-shadow transition-transform">
                <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                    <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <div class="p-3.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#5148c9]">{{ $photo->album }}</span>
                    <h3 class="font-bold text-slate-900 text-sm mt-0.5 truncate">{{ $photo->title }}</h3>
                </div>
            </a>
        @empty
            <div class="col-span-full joyful-surface p-8 text-center">
                <svg aria-hidden="true" class="mx-auto mb-3 h-12 w-12 text-[#4d96ff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5L6 20"/></svg>
                <p class="text-sm font-semibold text-slate-500">Belum ada foto dokumentasi di galeri.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection
