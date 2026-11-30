@extends('layouts.admin')

@section('page-title', $member->exists ? 'Edit Anggota' : 'Tambah Anggota')

@section('content')
<div class="max-w-2xl">
    <form method="POST"
          action="{{ $member->exists ? route('admin.members.update', $member) : route('admin.members.store') }}"
          enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if ($member->exists) @method('PATCH') @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $member->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">NIM / NIS</label>
                    <input type="text" name="student_id" value="{{ old('student_id', $member->student_id) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jabatan *</label>
                    <input type="text" name="position" value="{{ old('position', $member->position ?? 'Anggota') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_officer" value="1" @checked(old('is_officer', $member->is_officer))
                               class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                        <span class="text-sm font-semibold text-slate-700">Termasuk Pengurus Kelas (tampil di halaman Profil)</span>
                    </label>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Urutan Pengurus</label>
                    <input type="number" name="officer_order" value="{{ old('officer_order', $member->officer_order ?? 99) }}" min="0" max="999"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                    <p class="text-xs text-slate-400 mt-1">Angka kecil tampil lebih awal. Ketua = 1, dsb.</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Instagram</label>
                    <div class="flex items-center border border-slate-300 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-indigo-200 focus-within:border-indigo-500">
                        <span class="px-3 text-sm text-slate-400 bg-slate-50 border-r border-slate-300 py-2.5">@</span>
                        <input type="text" name="instagram" value="{{ old('instagram', ltrim($member->instagram ?? '', '@')) }}"
                               class="flex-1 px-3 py-2.5 text-sm outline-none">
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kutipan / Quote</label>
                    <input type="text" name="quote" value="{{ old('quote', $member->quote) }}" maxlength="255"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Foto Profil</label>
                    @if ($member->photo_path)
                        <img src="{{ asset('storage/' . $member->photo_path) }}" class="h-20 w-20 rounded-2xl object-cover mb-2">
                    @endif
                    <input type="file" name="photo" accept="image/*" class="text-sm text-slate-600">
                    <p class="text-xs text-slate-400 mt-1">Maks. 2MB. Format: JPG/PNG/WEBP</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.members.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-xs">
                {{ $member->exists ? 'Simpan Perubahan' : 'Tambah Anggota' }}
            </button>
        </div>
    </form>
</div>
@endsection
