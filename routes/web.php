<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ClassProfileController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\GalleryController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ───────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profile'])->name('profile');
Route::get('/anggota', [HomeController::class, 'members'])->name('members');
Route::get('/jadwal', [HomeController::class, 'schedules'])->name('schedules');
Route::get('/pengumuman', [HomeController::class, 'announcements'])->name('announcements');
Route::get('/pengumuman/{slug}', [HomeController::class, 'announcementShow'])->name('announcements.show');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');

// ─── Auth ─────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Admin (Protected) ────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Kelas
    Route::get('/profil', [ClassProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ClassProfileController::class, 'update'])->name('profile.update');

    // Anggota
    Route::resource('members', MemberController::class)->except(['show']);

    // Jadwal
    Route::resource('schedules', ScheduleController::class)->except(['show']);

    // Pengumuman
    Route::resource('announcements', AnnouncementController::class)->except(['show']);

    // Galeri
    Route::resource('galleries', GalleryController::class)->except(['show']);
});
