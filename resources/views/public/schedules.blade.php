@extends('layouts.app')

@section('title', 'Jadwal Kelas')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">Jadwal Pelajaran &amp; Kuliah</h1>
        <p class="text-sm text-slate-500 mt-1">Jadwal mingguan kelas dari hari Senin sampai Sabtu.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($days as $day)
            @php $items = $groupedSchedules->get($day, collect()); @endphp
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
                <div class="px-5 py-3.5 bg-slate-900 text-white flex items-center justify-between">
                    <h2 class="font-bold">{{ $day }}</h2>
                    <span class="text-xs text-slate-300">{{ $items->count() }} sesi</span>
                </div>
                <div class="divide-y divide-slate-100 flex-1">
                    @forelse ($items as $item)
                        <div class="p-4">
                            <div class="flex items-center justify-between text-xs font-semibold text-indigo-600">
                                <span>{{ substr($item->start_time, 0, 5) }} - {{ substr($item->end_time, 0, 5) }}</span>
                                @if ($item->room)
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $item->room }}</span>
                                @endif
                            </div>
                            <h3 class="mt-1 font-bold text-slate-900 text-sm">{{ $item->subject }}</h3>
                            @if ($item->lecturer)
                                <p class="text-xs text-slate-500 mt-0.5">{{ $item->lecturer }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">
                            Tidak ada jadwal di hari {{ $day }}.
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
