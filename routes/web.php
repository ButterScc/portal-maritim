<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\MaritimeCourseController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TrainingShipController;
use App\Http\Controllers\Admin\TrainingShipScheduleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Public\FacilityController as PublicFacilityController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MaritimeCourseController as PublicMaritimeCourseController;
use App\Http\Controllers\Public\PostController as PublicPostController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\ShipTrackingController;
use App\Http\Controllers\Public\StudyProgramController as PublicStudyProgramController;
use App\Http\Controllers\Public\TrainingScheduleController;
use App\Models\TrainingShip;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', ProfileController::class)->name('profile');
Route::get('/program-studi', PublicStudyProgramController::class)->name('study-programs');
Route::get('/fasilitas', PublicFacilityController::class)->name('facilities');

Route::get('/berita', [PublicPostController::class, 'index'])->name('posts.index');
Route::get('/berita/{slug}', [PublicPostController::class, 'show'])->name('posts.show');

Route::get('/pelatihan-bahari', [PublicMaritimeCourseController::class, 'index'])->name('courses.index');
Route::get('/pelatihan-bahari/{slug}', [PublicMaritimeCourseController::class, 'show'])->name('courses.show');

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
        Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
        Route::get('/berita/create', [PostController::class, 'create'])->name('posts.create');
        Route::post('/berita', [PostController::class, 'store'])->name('posts.store');
        Route::get('/berita/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::put('/berita/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::delete('/berita/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

        Route::get('/pengumuman', [PostController::class, 'index'])->name('announcements.index');
        Route::get('/pengumuman/create', [PostController::class, 'create'])->name('announcements.create');
        Route::post('/pengumuman', [PostController::class, 'store'])->name('announcements.store');
        Route::get('/pengumuman/{post}/edit', [PostController::class, 'edit'])->name('announcements.edit');
        Route::put('/pengumuman/{post}', [PostController::class, 'update'])->name('announcements.update');
        Route::delete('/pengumuman/{post}', [PostController::class, 'destroy'])->name('announcements.destroy');

        Route::get('/pelatihan-bahari', [MaritimeCourseController::class, 'index'])->name('courses.index');
        Route::get('/pelatihan-bahari/create', [MaritimeCourseController::class, 'create'])->name('courses.create');
        Route::post('/pelatihan-bahari', [MaritimeCourseController::class, 'store'])->name('courses.store');
        Route::get('/pelatihan-bahari/{course}/edit', [MaritimeCourseController::class, 'edit'])->name('courses.edit');
        Route::put('/pelatihan-bahari/{course}', [MaritimeCourseController::class, 'update'])->name('courses.update');
        Route::delete('/pelatihan-bahari/{course}', [MaritimeCourseController::class, 'destroy'])->name('courses.destroy');

        Route::get('/jadwal-kapal-latih', [TrainingShipScheduleController::class, 'index'])->name('schedules.index');
        Route::get('/jadwal-kapal-latih/create', [TrainingShipScheduleController::class, 'create'])->name('schedules.create');
        Route::post('/jadwal-kapal-latih', [TrainingShipScheduleController::class, 'store'])->name('schedules.store');
        Route::get('/jadwal-kapal-latih/{schedule}/edit', [TrainingShipScheduleController::class, 'edit'])->name('schedules.edit');
        Route::put('/jadwal-kapal-latih/{schedule}', [TrainingShipScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/jadwal-kapal-latih/{schedule}', [TrainingShipScheduleController::class, 'destroy'])->name('schedules.destroy');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/hero-slider', [HeroSlideController::class, 'index'])->name('hero-slides.index');
        Route::get('/hero-slider/create', [HeroSlideController::class, 'create'])->name('hero-slides.create');
        Route::post('/hero-slider', [HeroSlideController::class, 'store'])->name('hero-slides.store');
        Route::get('/hero-slider/{hero_slide}/edit', [HeroSlideController::class, 'edit'])->name('hero-slides.edit');
        Route::put('/hero-slider/{hero_slide}', [HeroSlideController::class, 'update'])->name('hero-slides.update');
        Route::delete('/hero-slider/{hero_slide}', [HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');

        Route::get('/sambutan-visi-misi', [PageController::class, 'index'])->name('pages.index');
        Route::post('/sambutan-visi-misi', [PageController::class, 'store'])->name('pages.store');
        Route::put('/sambutan-visi-misi/{key}', [PageController::class, 'update'])->name('pages.update');

        Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
        Route::get('/program-studi/create', [StudyProgramController::class, 'create'])->name('study-programs.create');
        Route::post('/program-studi', [StudyProgramController::class, 'store'])->name('study-programs.store');
        Route::get('/program-studi/{study_program}/edit', [StudyProgramController::class, 'edit'])->name('study-programs.edit');
        Route::put('/program-studi/{study_program}', [StudyProgramController::class, 'update'])->name('study-programs.update');
        Route::delete('/program-studi/{study_program}', [StudyProgramController::class, 'destroy'])->name('study-programs.destroy');

        Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
        Route::get('/fasilitas/create', [FacilityController::class, 'create'])->name('facilities.create');
        Route::post('/fasilitas', [FacilityController::class, 'store'])->name('facilities.store');
        Route::get('/fasilitas/{facility}/edit', [FacilityController::class, 'edit'])->name('facilities.edit');
        Route::put('/fasilitas/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
        Route::delete('/fasilitas/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

        Route::get('/kapal-latih', [TrainingShipController::class, 'index'])
            ->middleware('can:viewAny,'.TrainingShip::class)
            ->name('training-ships.index');
        Route::get('/kapal-latih/create', [TrainingShipController::class, 'create'])->name('training-ships.create');
        Route::post('/kapal-latih', [TrainingShipController::class, 'store'])->name('training-ships.store');
        Route::get('/kapal-latih/{training_ship}/edit', [TrainingShipController::class, 'edit'])->name('training-ships.edit');
        Route::put('/kapal-latih/{training_ship}', [TrainingShipController::class, 'update'])->name('training-ships.update');
        Route::post('/kapal-latih/{training_ship}/token', [TrainingShipController::class, 'regenerateToken'])->name('training-ships.token');
        Route::delete('/kapal-latih/{training_ship}', [TrainingShipController::class, 'destroy'])->name('training-ships.destroy');

        Route::get('/pengguna', [UserController::class, 'index'])
            ->middleware('can:viewAny,'.User::class)
            ->name('users.index');
        Route::get('/pengguna/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::get('/pengguna/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
