<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProgramStudiController;
use Illuminate\Support\Facades\Route;

// Beranda utama portal publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// Modul khusus Agenda Kajian & Jadwal Kegiatan
// Catatan: /agenda/events harus didefinisikan sebelum /agenda/{slug}
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agenda/events', [AgendaController::class, 'events'])->name('agenda.events');
Route::get('/agenda/{slug}', [AgendaController::class, 'show'])->name('agenda.show');

// Berita kampus
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

// Pengumuman resmi
Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [PengumumanController::class, 'show'])->name('pengumuman.show');

// Program studi
Route::get('/program-studi', [ProgramStudiController::class, 'index'])->name('prodi.index');
Route::get('/program-studi/{slug}', [ProgramStudiController::class, 'show'])->name('prodi.show');

// Autentikasi login/logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Proteksi panel admin: wajib login, akun aktif, dan memiliki role super_admin atau editor
Route::middleware(['auth', 'active', 'role:super_admin|editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', function () {
            return response('Panel Admin UIA — Akses Terverifikasi', 200);
        })->name('dashboard');
    });
