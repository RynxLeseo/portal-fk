<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPostController;
use App\Http\Controllers\StudyProgramController;
use App\Http\Controllers\WebinarController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', ProfileController::class)->name('profil');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('program-studi.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('program-studi.show');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('fasilitas.index');

Route::get('/berita', [PublicPostController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PublicPostController::class, 'beritaShow'])->name('berita.show');

Route::get('/pengumuman', [PublicPostController::class, 'pengumumanIndex'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [PublicPostController::class, 'pengumumanShow'])->name('pengumuman.show');

Route::get('/webinar', [WebinarController::class, 'index'])->name('webinar.index');
Route::get('/webinar/{slug}', [WebinarController::class, 'show'])->name('webinar.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')
    ->middleware(['auth', 'can:access-admin'])
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
    });
