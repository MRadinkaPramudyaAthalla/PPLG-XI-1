@extends('layouts.admin')

@section('page-title', $announcement->exists ? 'Edit Pengumuman' : 'Buat Pengumuman')

@section('content')
<div class="max-w-2xl">
    <form method="POST"
          action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
          class="space-y-5">
        @csrf
        @if ($announcement->exists) @method('PATCH') @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Pengumuman *</label>
                <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori *</label>
                <select name="category" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 outline-none">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $announcement->category ?? 'Info') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Isi Pengumuman *</label>
                <textarea name="content" rows="8" required
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none resize-y">{{ old('content', $announcement->content) }}</textarea>
            </div>
            <div class="flex flex-wrap gap-6 pt-1">
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->is_published ?? true))
                           class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                    <span class="text-sm font-semibold text-slate-700">Tayangkan sekarang</span>
                </label>
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $announcement->is_pinned))
                           class="rounded border-slate-300 text-amber-500 focus:ring-amber-400 w-4 h-4">
                    <span class="text-sm font-semibold text-slate-700">📌 Sematkan di atas</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.announcements.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-xs">
                {{ $announcement->exists ? 'Simpan Perubahan' : 'Publikasikan' }}
            </button>
        </div>
    </form>
</div>
@endsection
