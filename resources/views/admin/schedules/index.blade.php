@extends('layouts.admin')

@section('page-title', 'Kelola Jadwal')

@section('content')
<div class="flex justify-end mb-5">
    <a href="{{ route('admin.schedules.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition shadow-xs">
        + Tambah Jadwal
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach ($days as $day)
        @php $items = $groupedSchedules->get($day, collect()); @endphp
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 bg-slate-900 text-white flex items-center justify-between">
                <h2 class="font-bold text-sm">{{ $day }}</h2>
                <span class="text-xs text-slate-400">{{ $items->count() }} sesi</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($items as $item)
                    <div class="p-4 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-indigo-600">{{ substr($item->start_time, 0, 5) }} - {{ substr($item->end_time, 0, 5) }}</div>
                            <p class="font-bold text-slate-900 text-sm">{{ $item->subject }}</p>
                            <p class="text-xs text-slate-500">{{ $item->lecturer }}</p>
                            @if ($item->room) <p class="text-xs text-slate-400">{{ $item->room }}</p> @endif
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ route('admin.schedules.edit', $item) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition">Edit</a>
                            <form method="POST" action="{{ route('admin.schedules.destroy', $item) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-600 text-xs font-semibold hover:bg-rose-100 transition">×</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-xs text-slate-400">Tidak ada jadwal.</div>
                @endforelse
            </div>
        </div>
    @endforeach
</div>
@endsection
