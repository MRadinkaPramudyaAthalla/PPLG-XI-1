@extends('layouts.app')

@section('title', 'Login Pengurus')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="joyful-surface joyful-shadow-lg p-8">
        <div class="text-center mb-6">
            <div class="inline-flex h-12 w-12 rounded-2xl bg-[var(--joyful-gradient)] text-white font-bold items-center justify-center text-lg mb-3 joyful-shadow">
                WK
            </div>
            <h1 class="text-2xl font-bold text-slate-900">Login Pengurus Kelas</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk untuk mengelola data kelas, jadwal, pengumuman, dan galeri.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="admin@webkelas.test"
                       class="joyful-focus w-full rounded-xl border border-[var(--joyful-border)] px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                <input type="password" id="password" name="password" required
                       placeholder="••••••••"
                       class="joyful-focus w-full rounded-xl border border-[var(--joyful-border)] px-3.5 py-2.5 text-sm">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="joyful-focus rounded border-[var(--joyful-border)] text-[var(--joyful-indigo)]">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="joyful-focus w-full py-2.5 px-4 rounded-xl bg-[var(--joyful-indigo)] hover:-translate-y-0.5 text-white font-bold text-sm transition-transform joyful-shadow">
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</div>
@endsection
