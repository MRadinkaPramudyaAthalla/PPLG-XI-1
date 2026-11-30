@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    @php
        $cards = [
            ['label' => 'Total Anggota', 'value' => $stats['members'], 'route' => 'admin.members.index', 'color' => 'indigo'],
            ['label' => 'Sesi Jadwal', 'value' => $stats['schedules'], 'route' => 'admin.schedules.index', 'color' => 'sky'],
            ['label' => 'Pengumuman Tayang', 'value' => $stats['published_announcements'] . '/' . $stats['announcements'], 'route' => 'admin.announcements.index', 'color' => 'amber'],
            ['label' => 'Foto Galeri', 'value' => $stats['galleries'], 'route' => 'admin.galleries.index', 'color' => 'emerald'],
        ];
    @endphp
    @foreach ($cards as $card)
        <a href="{{ route($card['route']) }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs hover:border-{{ $card['color'] }}-300 hover:shadow-md transition">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $card['label'] }}</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ $card['value'] }}</p>
        </a>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="font-bold text-slate-900">Pengumuman Terbaru</h2>
        <a href="{{ route('admin.announcements.create') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
            + Tambah
        </a>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse ($recentAnnouncements as $item)
            <div class="px-6 py-4 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-xs font-semibold text-slate-400">{{ $item->category }}</span>
                        @if ($item->is_pinned) <span class="text-xs text-amber-500">📌</span> @endif
                        @if (!$item->is_published) <span class="px-2 py-0.5 rounded text-xs bg-slate-100 text-slate-500">Draft</span> @endif
                    </div>
                    <p class="font-semibold text-slate-900 truncate">{{ $item->title }}</p>
                    <p class="text-xs text-slate-400">{{ $item->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.announcements.edit', $item) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition">Edit</a>
                </div>
            </div>
        @empty
            <div class="px-6 py-8 text-center text-sm text-slate-500">Belum ada pengumuman.</div>
        @endforelse
    </div>
</div>
@endsection
