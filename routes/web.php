<?php

use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\LeaderMessageController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\SystemLinkController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VisionMissionController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

// ==================== HALAMAN PUBLIK ====================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Modul khusus Agenda Kajian & Jadwal Kegiatan
// Catatan: /agenda/events harus didefinisikan sebelum /agenda/{slug}
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agenda/events', [AgendaController::class, 'events'])->name('agenda.events');
Route::get('/agenda/{slug}', [AgendaController::class, 'show'])->name('agenda.show');

// Berita kampus
Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('berita.show');

// Pengumuman resmi
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('pengumuman.show');

// Program studi
Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('prodi.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('prodi.show');

// ==================== AUTENTIKASI ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ==================== PANEL ADMIN (RBAC) ====================
Route::middleware(['auth', 'active', 'role:super_admin|editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Modul khusus Agenda Kajian & Jadwal Kegiatan (super_admin & editor)
        Route::middleware('permission:agenda.lihat')->group(function () {
            Route::get('agendas', [AdminAgendaController::class, 'index'])->name('agendas.index');
        });
        Route::middleware('permission:agenda.tambah')->group(function () {
            Route::get('agendas/create', [AdminAgendaController::class, 'create'])->name('agendas.create');
            Route::post('agendas', [AdminAgendaController::class, 'store'])->name('agendas.store');
        });
        Route::middleware('permission:agenda.ubah')->group(function () {
            Route::get('agendas/{agenda}/edit', [AdminAgendaController::class, 'edit'])->name('agendas.edit');
            Route::put('agendas/{agenda}', [AdminAgendaController::class, 'update'])->name('agendas.update');
        });
        Route::middleware('permission:agenda.terbitkan')->group(function () {
            Route::patch('agendas/{agenda}/toggle-active', [AdminAgendaController::class, 'toggleActive'])->name('agendas.toggle-active');
            Route::patch('agendas/{agenda}/toggle-featured', [AdminAgendaController::class, 'toggleFeatured'])->name('agendas.toggle-featured');
            Route::patch('agendas/{agenda}/order', [AdminAgendaController::class, 'updateOrder'])->name('agendas.update-order');
        });
        Route::middleware('permission:agenda.hapus')->group(function () {
            Route::delete('agendas/{agenda}', [AdminAgendaController::class, 'destroy'])->name('agendas.destroy');
        });

        // Berita (super_admin & editor; pembatasan kepemilikan via NewsPolicy)
        Route::middleware('permission:berita.lihat')->group(function () {
            Route::get('news', [AdminNewsController::class, 'index'])->name('news.index');
        });
        Route::middleware('permission:berita.tambah')->group(function () {
            Route::get('news/create', [AdminNewsController::class, 'create'])->name('news.create');
            Route::post('news', [AdminNewsController::class, 'store'])->name('news.store');
        });
        Route::middleware('permission:berita.ubah')->group(function () {
            Route::get('news/{news}/edit', [AdminNewsController::class, 'edit'])->name('news.edit');
            Route::put('news/{news}', [AdminNewsController::class, 'update'])->name('news.update');
        });
        Route::middleware('permission:berita.terbitkan')->group(function () {
            Route::patch('news/{news}/toggle-publish', [AdminNewsController::class, 'togglePublish'])->name('news.toggle-publish');
        });
        Route::middleware('permission:berita.hapus')->group(function () {
            Route::delete('news/{news}', [AdminNewsController::class, 'destroy'])->name('news.destroy');
        });

        // Pengumuman (super_admin & editor; pembatasan kepemilikan via AnnouncementPolicy)
        Route::middleware('permission:pengumuman.lihat')->group(function () {
            Route::get('announcements', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
        });
        Route::middleware('permission:pengumuman.tambah')->group(function () {
            Route::get('announcements/create', [AdminAnnouncementController::class, 'create'])->name('announcements.create');
            Route::post('announcements', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
        });
        Route::middleware('permission:pengumuman.ubah')->group(function () {
            Route::get('announcements/{announcement}/edit', [AdminAnnouncementController::class, 'edit'])->name('announcements.edit');
            Route::put('announcements/{announcement}', [AdminAnnouncementController::class, 'update'])->name('announcements.update');
        });
        Route::middleware('permission:pengumuman.terbitkan')->group(function () {
            Route::patch('announcements/{announcement}/toggle-publish', [AdminAnnouncementController::class, 'togglePublish'])->name('announcements.toggle-publish');
        });
        Route::middleware('permission:pengumuman.hapus')->group(function () {
            Route::delete('announcements/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');
        });

        // Modul Konten Portal (khusus super_admin)
        Route::middleware('role:super_admin')->group(function () {
            // Hero Slider
            Route::resource('hero-slides', HeroSlideController::class)->except(['show']);
            Route::patch('hero-slides/{hero_slide}/toggle-active', [HeroSlideController::class, 'toggleActive'])->name('hero-slides.toggle-active');

            // Sambutan Pimpinan (form tunggal)
            Route::get('leader-messages', [LeaderMessageController::class, 'edit'])->name('leader-messages.edit');
            Route::put('leader-messages', [LeaderMessageController::class, 'update'])->name('leader-messages.update');

            // Visi & Misi
            Route::resource('vision-missions', VisionMissionController::class)->except(['show']);
            Route::patch('vision-missions/{vision_mission}/toggle-active', [VisionMissionController::class, 'toggleActive'])->name('vision-missions.toggle-active');

            // Program Studi
            Route::resource('study-programs', AdminStudyProgramController::class)->except(['show']);
            Route::patch('study-programs/{study_program}/toggle-active', [AdminStudyProgramController::class, 'toggleActive'])->name('study-programs.toggle-active');

            // Fasilitas
            Route::resource('facilities', FacilityController::class)->except(['show']);
            Route::patch('facilities/{facility}/toggle-active', [FacilityController::class, 'toggleActive'])->name('facilities.toggle-active');

            // Testimoni
            Route::resource('testimonials', TestimonialController::class)->except(['show']);
            Route::patch('testimonials/{testimonial}/toggle-active', [TestimonialController::class, 'toggleActive'])->name('testimonials.toggle-active');

            // Tautan Sistem
            Route::resource('system-links', SystemLinkController::class)->except(['show']);
            Route::patch('system-links/{system_link}/toggle-active', [SystemLinkController::class, 'toggleActive'])->name('system-links.toggle-active');

            // Pengaturan Situs (form tunggal)
            Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');

            // Manajemen Pengguna
            Route::resource('users', UserController::class)->except(['show']);
            Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
        });
    });
