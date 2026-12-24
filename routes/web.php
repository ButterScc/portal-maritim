<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModulePlaceholderController;
use App\Http\Controllers\Admin\TrainingShipController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Public\FacilityController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MaritimeCourseController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\ShipTrackingController;
use App\Http\Controllers\Public\StudyProgramController;
use App\Http\Controllers\Public\TrainingScheduleController;
use App\Models\TrainingShip;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', ProfileController::class)->name('profile');
Route::get('/program-studi', StudyProgramController::class)->name('study-programs');
Route::get('/fasilitas', FacilityController::class)->name('facilities');

Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/pelatihan-bahari', [MaritimeCourseController::class, 'index'])->name('courses.index');
Route::get('/pelatihan-bahari/{slug}', [MaritimeCourseController::class, 'show'])->name('courses.show');

Route::get('/jadwal-kapal-latih', [TrainingScheduleController::class, 'index'])->name('schedules.index');
Route::get('/pelacakan-kapal', ShipTrackingController::class)->name('tracking.index');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.attempt');
});

Route::post('/admin/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/berita', fn () => app(ModulePlaceholderController::class)('Kelola Berita', 'Modul kelola berita akan dikerjakan pada Tahap 3.'))
            ->name('posts.index');
        Route::get('/pengumuman', fn () => app(ModulePlaceholderController::class)('Kelola Pengumuman', 'Modul kelola pengumuman akan dikerjakan pada Tahap 3.'))
            ->name('announcements.index');
        Route::get('/pelatihan-bahari', fn () => app(ModulePlaceholderController::class)('Kelola Pelatihan Bahari', 'Modul kelola pelatihan bahari akan dikerjakan pada Tahap 3.'))
            ->name('courses.index');
        Route::get('/jadwal-kapal-latih', fn () => app(ModulePlaceholderController::class)('Kelola Jadwal Kapal Latih', 'Modul kelola jadwal kapal latih akan dikerjakan pada Tahap 3.'))
            ->name('schedules.index');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/hero-slider', fn () => app(ModulePlaceholderController::class)('Kelola Hero Slider', 'Modul hero slider akan dikerjakan pada Tahap 3.'))
            ->name('hero-slides.index');
        Route::get('/sambutan-visi-misi', fn () => app(ModulePlaceholderController::class)('Kelola Sambutan & Visi Misi', 'Modul sambutan dan visi misi akan dikerjakan pada Tahap 3.'))
            ->name('pages.index');
        Route::get('/program-studi', fn () => app(ModulePlaceholderController::class)('Kelola Program Studi', 'Modul program studi akan dikerjakan pada Tahap 3.'))
            ->name('study-programs.index');
        Route::get('/fasilitas', fn () => app(ModulePlaceholderController::class)('Kelola Fasilitas', 'Modul fasilitas akan dikerjakan pada Tahap 3.'))
            ->name('facilities.index');
        Route::get('/kapal-latih', [TrainingShipController::class, 'index'])
            ->middleware('can:viewAny,'.TrainingShip::class)
            ->name('training-ships.index');
        Route::get('/pengguna', [UserController::class, 'index'])
            ->middleware('can:viewAny,'.User::class)
            ->name('users.index');
    });
});
