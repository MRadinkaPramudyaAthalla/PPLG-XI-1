@extends('layouts.admin')

@section('page-title', 'Kelola Galeri')

@section('content')
<div class="flex justify-end mb-5">
    <a href="{{ route('admin.galleries.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition shadow-xs">
        + Upload Foto
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse ($galleries as $photo)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden group">
            <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->title }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            </div>
            <div class="p-4">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-indigo-600">{{ $photo->album }}</span>
                    @if ($photo->event_date)
                        <span class="text-[11px] text-slate-400">{{ $photo->event_date->format('d M Y') }}</span>
                    @endif
                </div>
                <h3 class="font-bold text-slate-900 text-sm truncate">{{ $photo->title }}</h3>
                @if ($photo->caption)
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $photo->caption }}</p>
                @endif
                <div class="flex items-center gap-2 mt-3">
                    <a href="{{ route('admin.galleries.edit', $photo) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition">Edit Info</a>
                    <form method="POST" action="{{ route('admin.galleries.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 text-xs font-semibold hover:bg-rose-100 transition">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
            Belum ada foto. <a href="{{ route('admin.galleries.create') }}" class="text-indigo-600 font-semibold">Upload sekarang →</a>
        </div>
    @endforelse
</div>
@endsection
