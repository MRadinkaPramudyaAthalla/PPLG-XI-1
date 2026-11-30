@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('announcements') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:text-indigo-700 mb-6">
        ← Kembali ke Pengumuman
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-8">
            <div class="flex flex-wrap items-center gap-2 mb-4">
                @if ($announcement->is_pinned)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">📌 Disematkan</span>
                @endif
                @php
                    $catColor = match($announcement->category) {
                        'Penting' => 'bg-rose-50 text-rose-700',
                        'Tugas' => 'bg-sky-50 text-sky-700',
                        'Acara' => 'bg-emerald-50 text-emerald-700',
                        default => 'bg-slate-100 text-slate-600',
                    };
                @endphp
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $catColor }}">{{ $announcement->category }}</span>
                <span class="ml-auto text-xs text-slate-400">{{ optional($announcement->published_at)->format('d M Y, H:i') }} WIB</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">{{ $announcement->title }}</h1>
            <p class="mt-2 text-sm text-slate-500">Oleh: <span class="font-semibold">{{ $announcement->user->name ?? 'Pengurus Kelas' }}</span></p>

            <div class="mt-6 pt-6 border-t border-slate-100 prose prose-slate max-w-none text-slate-700 leading-relaxed whitespace-pre-line">
                {!! nl2br(e($announcement->content)) !!}
            </div>
        </div>
    </div>
</div>
@endsection
