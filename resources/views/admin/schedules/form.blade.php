@extends('layouts.admin')

@section('page-title', $schedule->exists ? 'Edit Jadwal' : 'Tambah Jadwal')

@section('content')
<div class="max-w-lg">
    <form method="POST"
          action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}"
          class="space-y-5">
        @csrf
        @if ($schedule->exists) @method('PATCH') @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Hari *</label>
                <select name="day" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 outline-none">
                    @foreach ($days as $day)
                        <option value="{{ $day }}" @selected(old('day', $schedule->day) === $day)>{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jam Mulai *</label>
                    <input type="time" name="start_time" value="{{ old('start_time', substr($schedule->start_time ?? '07:30', 0, 5)) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jam Selesai *</label>
                    <input type="time" name="end_time" value="{{ old('end_time', substr($schedule->end_time ?? '09:00', 0, 5)) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mata Pelajaran / Kuliah *</label>
                <input type="text" name="subject" value="{{ old('subject', $schedule->subject) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Guru / Dosen</label>
                <input type="text" name="lecturer" value="{{ old('lecturer', $schedule->lecturer) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Ruangan</label>
                <input type="text" name="room" value="{{ old('room', $schedule->room) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 outline-none">
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.schedules.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-xs">
                {{ $schedule->exists ? 'Simpan Perubahan' : 'Tambah Jadwal' }}
            </button>
        </div>
    </form>
</div>
@endsection
