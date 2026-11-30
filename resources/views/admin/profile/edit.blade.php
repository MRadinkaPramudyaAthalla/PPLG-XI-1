@extends('layouts.admin')

@section('page-title', 'Profil Kelas')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PATCH')

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
            <h2 class="font-bold text-slate-900 text-lg border-b border-slate-100 pb-3">Informasi Utama Kelas</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Kelas *</label>
                    <input type="text" name="class_name" value="{{ old('class_name', $profile->class_name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tahun Ajaran *</label>
                    <input type="text" name="academic_year" value="{{ old('academic_year', $profile->academic_year) }}" placeholder="2026/2027" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Wali Kelas / Dosen Pembimbing</label>
                <input type="text" name="homeroom_teacher" value="{{ old('homeroom_teacher', $profile->homeroom_teacher) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Motto Kelas</label>
                <input type="text" name="motto" value="{{ old('motto', $profile->motto) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi / Tentang Kelas</label>
                <textarea name="description" rows="4"
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">{{ old('description', $profile->description) }}</textarea>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
            <h2 class="font-bold text-slate-900 text-lg border-b border-slate-100 pb-3">Logo &amp; Banner</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Logo Kelas</label>
                    @if ($profile->logo_path)
                        <img src="{{ asset('storage/' . $profile->logo_path) }}" class="h-16 w-16 rounded-xl object-cover mb-2">
                    @endif
                    <input type="file" name="logo" accept="image/*" class="text-sm text-slate-600">
                    <p class="text-xs text-slate-400 mt-1">Maks. 2MB. Format: JPG/PNG/WEBP</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Banner / Cover Kelas</label>
                    @if ($profile->banner_path)
                        <img src="{{ asset('storage/' . $profile->banner_path) }}" class="h-16 rounded-xl object-cover w-full mb-2">
                    @endif
                    <input type="file" name="banner" accept="image/*" class="text-sm text-slate-600">
                    <p class="text-xs text-slate-400 mt-1">Maks. 5MB. Rasio 16:9 direkomendasikan.</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-xs">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
