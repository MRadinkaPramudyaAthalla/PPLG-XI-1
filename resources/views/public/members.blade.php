@extends('layouts.app')

@section('title', 'Direktori Anggota')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Direktori Anggota Kelas</h1>
            <p class="text-sm text-slate-500 mt-1">Total {{ $members->count() }} anggota terdaftar.</p>
        </div>

        <form method="GET" action="{{ route('members') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIM/NIS, jabatan..."
                   class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm w-64 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            <select name="filter" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-indigo-500 outline-none">
                <option value="">Semua Anggota</option>
                <option value="pengurus" @selected(request('filter') === 'pengurus')>Pengurus Saja</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                Cari
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse ($members as $member)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between shadow-xs hover:border-indigo-200 transition">
                <div>
                    <div class="flex items-center gap-3.5">
                        @if ($member->photo_path)
                            <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->name }}" class="h-12 w-12 rounded-xl object-cover shrink-0">
                        @else
                            <div class="h-12 w-12 rounded-xl {{ $member->is_officer ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700' }} font-bold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($member->name, 0, 2)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <h3 class="font-bold text-slate-900 truncate">{{ $member->name }}</h3>
                            <p class="text-xs text-slate-400">{{ $member->student_id ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="mt-3">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $member->is_officer ? 'bg-indigo-50 text-indigo-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $member->position }}
                        </span>
                    </div>

                    @if ($member->quote)
                        <p class="mt-3 text-xs text-slate-600 italic">"{{ $member->quote }}"</p>
                    @endif
                </div>

                @if ($member->instagram)
                    <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-500">
                        @<span>{{ ltrim($member->instagram, '@') }}</span>
                    </div>
                @endif
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Tidak ada anggota yang cocok dengan pencarian Anda.
            </div>
        @endforelse
    </div>
</div>
@endsection
