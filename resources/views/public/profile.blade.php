@extends('layouts.app')

@section('title', 'Profil & Struktur Kelas')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-xs">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 mb-3">
            Tahun Ajaran {{ $profile->academic_year ?? date('Y') }}
        </span>
        <h1 class="text-3xl font-extrabold text-slate-900">{{ $profile->class_name ?? 'Profil Kelas' }}</h1>
        @if (!empty($profile?->motto))
            <p class="mt-2 text-lg font-medium text-indigo-600">"{{ $profile->motto }}"</p>
        @endif
        @if (!empty($profile?->description))
            <p class="mt-4 text-slate-600 leading-relaxed max-w-3xl">{{ $profile->description }}</p>
        @endif

        @if (!empty($profile?->homeroom_teacher))
            <div class="mt-6 pt-6 border-t border-slate-100 flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center">
                    {{ strtoupper(substr($profile->homeroom_teacher, 0, 1)) }}
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Wali Kelas / Dosen Pembimbing</p>
                    <p class="font-bold text-slate-900">{{ $profile->homeroom_teacher }}</p>
                </div>
            </div>
        @endif
    </div>

    <div>
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Struktur Pengurus Kelas</h2>
            <p class="text-sm text-slate-500 mt-1">Susunan pengurus inti yang mengkoordinasikan kegiatan dan informasi kelas.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($officers as $officer)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 flex items-start gap-4 shadow-xs">
                    @if ($officer->photo_path)
                        <img src="{{ asset('storage/' . $officer->photo_path) }}" alt="{{ $officer->name }}" class="h-14 w-14 rounded-2xl object-cover shrink-0">
                    @else
                        <div class="h-14 w-14 rounded-2xl bg-indigo-600 text-white font-bold text-lg flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($officer->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 mb-1.5">
                            {{ $officer->position }}
                        </span>
                        <h3 class="font-bold text-slate-900 truncate">{{ $officer->name }}</h3>
                        @if ($officer->student_id)
                            <p class="text-xs text-slate-400">NIM/NIS: {{ $officer->student_id }}</p>
                        @endif
                        @if ($officer->quote)
                            <p class="mt-2 text-xs text-slate-600 italic">"{{ $officer->quote }}"</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                    Belum ada pengurus yang ditetapkan.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
