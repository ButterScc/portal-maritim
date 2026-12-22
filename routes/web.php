<?php

use App\Http\Controllers\Public\FacilityController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MaritimeCourseController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\ShipTrackingController;
use App\Http\Controllers\Public\StudyProgramController;
use App\Http\Controllers\Public\TrainingScheduleController;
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
