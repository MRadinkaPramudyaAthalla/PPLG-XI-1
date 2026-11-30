@extends('layouts.admin')

@section('page-title', $gallery->exists ? 'Edit Info Foto' : 'Upload Foto')

@section('content')
<div class="max-w-lg">
    <form method="POST"
          action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
          enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if ($gallery->exists) @method('PATCH') @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
            @if (!$gallery->exists)
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Upload Foto * <span class="text-xs font-normal text-slate-400">(bisa pilih lebih dari 1)</span></label>
                    <input type="file" name="images[]" accept="image/*" multiple required class="text-sm text-slate-600">
                    <p class="text-xs text-slate-400 mt-1">Maks. 5MB per foto. Format: JPG/PNG/WEBP</p>
                </div>
            @else
                <div class="aspect-video bg-slate-100 rounded-xl overflow-hidden">
                    <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Foto *</label>
                <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Album *</label>
                    <input type="text" name="album" value="{{ old('album', $gallery->album ?? 'Kegiatan') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal Kegiatan</label>
                    <input type="date" name="event_date" value="{{ old('event_date', optional($gallery->event_date)->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Keterangan / Caption</label>
                <textarea name="caption" rows="3"
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">{{ old('caption', $gallery->caption) }}</textarea>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.galleries.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-xs">
                {{ $gallery->exists ? 'Simpan Perubahan' : 'Upload Foto' }}
            </button>
        </div>
    </form>
</div>
@endsection
