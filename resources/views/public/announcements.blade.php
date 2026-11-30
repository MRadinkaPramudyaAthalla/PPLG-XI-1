@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Pengumuman &amp; Info Kelas</h1>
            <p class="text-sm text-slate-500 mt-1">Info terbaru seputar tugas, acara, dan kegiatan kelas.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('announcements') }}"
               class="joyful-focus px-3.5 py-1.5 rounded-full text-xs font-bold {{ !request('category') ? 'bg-[var(--joyful-indigo)] text-white joyful-shadow' : 'bg-[#eef1ff] text-[#5148c9] hover:-translate-y-0.5' }} transition-transform">
                Semua
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('announcements', ['category' => $cat]) }}"
                   class="joyful-focus px-3.5 py-1.5 rounded-full text-xs font-bold {{ request('category') === $cat ? 'bg-[var(--joyful-indigo)] text-white joyful-shadow' : 'bg-[#eef1ff] text-[#5148c9] hover:-translate-y-0.5' }} transition-transform">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($announcements as $item)
            <a href="{{ route('announcements.show', $item->slug) }}"
               class="joyful-focus block joyful-surface p-6 hover:-translate-y-1 hover:joyful-shadow transition-transform flex flex-col">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    @if ($item->is_pinned)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">📌 Disematkan</span>
                    @endif
                    @php
                        $catColor = match($item->category) {
                            'Penting' => 'bg-rose-50 text-rose-700',
                            'Tugas' => 'bg-sky-50 text-sky-700',
                            'Acara' => 'bg-emerald-50 text-emerald-700',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $catColor }}">{{ $item->category }}</span>
                    <span class="ml-auto text-xs text-slate-400">{{ optional($item->published_at)->format('d M Y') }}</span>
                </div>
                <h2 class="font-bold text-slate-900 text-base leading-snug">{{ $item->title }}</h2>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed line-clamp-3 flex-1">
                    {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 160) }}
                </p>
                <div class="mt-4 text-xs font-semibold text-indigo-600">Baca selengkapnya →</div>
            </a>
        @empty
            <div class="col-span-full joyful-surface p-10 text-center text-sm text-slate-500">
                Belum ada pengumuman yang dipublikasikan.
            </div>
        @endforelse
    </div>

    @if ($announcements->hasPages())
        <div class="mt-10">{{ $announcements->links() }}</div>
    @endif
</div>
@endsection
