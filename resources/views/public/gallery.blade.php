@extends('layouts.app')

@section('title', 'Galeri Dokumentasi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Galeri Dokumentasi Kelas</h1>
            <p class="text-sm text-slate-500 mt-1">Momen dan kenangan bersama selama satu tahun ajaran.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('gallery') }}"
               class="joyful-focus px-3.5 py-1.5 rounded-full text-xs font-bold {{ !request('album') ? 'bg-[var(--joyful-indigo)] text-white joyful-shadow' : 'bg-[#eef1ff] text-[#5148c9] hover:-translate-y-0.5' }} transition-transform">
                Semua
            </a>
            @foreach ($albums as $album)
                <a href="{{ route('gallery', ['album' => $album]) }}"
                   class="joyful-focus px-3.5 py-1.5 rounded-full text-xs font-bold {{ request('album') === $album ? 'bg-[var(--joyful-indigo)] text-white joyful-shadow' : 'bg-[#eef1ff] text-[#5148c9] hover:-translate-y-0.5' }} transition-transform">
                    {{ $album }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" id="gallery-grid">
        @forelse ($galleries as $photo)
            <button type="button"
                    class="joyful-focus joyful-surface group overflow-hidden text-left cursor-pointer hover:-translate-y-1 hover:joyful-shadow transition-transform"
                    onclick="openLightbox(this, '{{ asset('storage/' . $photo->image_path) }}', '{{ addslashes($photo->title) }}', '{{ addslashes($photo->caption ?? '') }}', '{{ $photo->album }}', '{{ optional($photo->event_date)->format('d M Y') }}')"
                    aria-label="Buka pratinjau {{ $photo->title }}">
                <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                    <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </button>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-indigo-600">{{ $photo->album }}</span>
                        @if ($photo->event_date)
                            <span class="text-[11px] text-slate-400">{{ $photo->event_date->format('d M Y') }}</span>
                        @endif
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm truncate">{{ $photo->title }}</h3>
                    @if ($photo->caption)
                        <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $photo->caption }}</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full joyful-surface p-10 text-center text-sm text-slate-500">
                Belum ada foto di galeri.
            </div>
        @endforelse
    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox" role="dialog" aria-modal="true" aria-labelledby="lb-title"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm hidden"
     onclick="closeLightbox(event)">
    <div class="relative max-w-4xl w-full mx-4 bg-slate-900 rounded-2xl overflow-hidden" onclick="event.stopPropagation()">
        <button type="button" aria-label="Tutup pratinjau gambar" onclick="closeLightbox()" class="absolute top-3 right-3 z-10 p-2 rounded-lg bg-black/50 text-white hover:bg-black/70 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <img id="lb-img" src="" alt="" class="w-full max-h-[70vh] object-contain">
        <div class="p-5">
            <div class="flex items-center gap-2 mb-1">
                <span id="lb-album" class="text-xs font-semibold uppercase tracking-wider text-indigo-400"></span>
                <span id="lb-date" class="text-xs text-slate-400"></span>
            </div>
            <h3 id="lb-title" class="font-bold text-white text-lg"></h3>
            <p id="lb-caption" class="mt-1 text-sm text-slate-300"></p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let lightboxTrigger = null;

    function openLightbox(trigger, src, title, caption, album, date) {
        lightboxTrigger = trigger;
        document.getElementById('lb-img').src = src;
        document.getElementById('lb-title').textContent = title;
        document.getElementById('lb-caption').textContent = caption;
        document.getElementById('lb-album').textContent = album;
        document.getElementById('lb-date').textContent = date;
        document.getElementById('lightbox').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        document.querySelector('#lightbox button[aria-label="Tutup pratinjau gambar"]')?.focus();
    }
    function closeLightbox(event) {
        if (!event || event.target === document.getElementById('lightbox')) {
            document.getElementById('lightbox').classList.add('hidden');
            document.body.style.overflow = '';
            lightboxTrigger?.focus();
        }
    }
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeLightbox(); });
</script>
@endpush
@endsection
