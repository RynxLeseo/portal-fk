<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WebinarController as AdminWebinarController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPostController;
use App\Http\Controllers\StudyProgramController;
use App\Http\Controllers\WebinarController;
use App\Http\Controllers\WebinarRegistrationController;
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
Route::post('/webinar/{slug}/daftar', [WebinarRegistrationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('webinar.register.store');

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

        Route::middleware('can:manage-posts')->group(function (): void {
            Route::prefix('berita')->name('berita.')->group(function (): void {
                Route::get('/', [PostController::class, 'beritaIndex'])->name('index');
                Route::get('/create', [PostController::class, 'beritaCreate'])->name('create');
                Route::post('/', [PostController::class, 'beritaStore'])->name('store');
                Route::get('/{post}/edit', [PostController::class, 'beritaEdit'])->name('edit');
                Route::put('/{post}', [PostController::class, 'beritaUpdate'])->name('update');
                Route::patch('/{post}', [PostController::class, 'beritaUpdate'])->name('update');
                Route::delete('/{post}', [PostController::class, 'beritaDestroy'])->name('destroy');
            });

            Route::prefix('pengumuman')->name('pengumuman.')->group(function (): void {
                Route::get('/', [PostController::class, 'pengumumanIndex'])->name('index');
                Route::get('/create', [PostController::class, 'pengumumanCreate'])->name('create');
                Route::post('/', [PostController::class, 'pengumumanStore'])->name('store');
                Route::get('/{post}/edit', [PostController::class, 'pengumumanEdit'])->name('edit');
                Route::put('/{post}', [PostController::class, 'pengumumanUpdate'])->name('update');
                Route::patch('/{post}', [PostController::class, 'pengumumanUpdate'])->name('update');
                Route::delete('/{post}', [PostController::class, 'pengumumanDestroy'])->name('destroy');
            });
        });

        Route::middleware('can:manage-content')->group(function (): void {
            Route::resource('hero-slider', HeroSlideController::class)
                ->except(['show'])
                ->parameters(['hero-slider' => 'heroSlide'])
                ->names('hero-slides');

            Route::prefix('halaman')->name('pages.')->group(function (): void {
                Route::get('/sambutan', [PageController::class, 'editSambutan'])->name('sambutan.edit');
                Route::put('/sambutan', [PageController::class, 'updateSambutan'])->name('sambutan.update');
                Route::patch('/sambutan', [PageController::class, 'updateSambutan'])->name('sambutan.update');
                Route::get('/visi-misi', [PageController::class, 'editVisiMisi'])->name('visi-misi.edit');
                Route::put('/visi-misi', [PageController::class, 'updateVisiMisi'])->name('visi-misi.update');
                Route::patch('/visi-misi', [PageController::class, 'updateVisiMisi'])->name('visi-misi.update');
            });

            Route::resource('program-studi', AdminStudyProgramController::class)
                ->except(['show'])
                ->parameters(['program-studi' => 'studyProgram'])
                ->names('study-programs');

            Route::resource('fasilitas', AdminFacilityController::class)
                ->except(['show'])
                ->parameters(['fasilitas' => 'facility'])
                ->names('facilities');

            Route::resource('tautan', SiteLinkController::class)
                ->except(['show'])
                ->parameters(['tautan' => 'siteLink'])
                ->names('site-links');
        });

        Route::middleware('can:manage-webinars')->group(function (): void {
            Route::get('/webinar/{webinar}/pendaftar', [AdminRegistrationController::class, 'index'])
                ->name('webinars.registrations.index');

            Route::resource('webinar', AdminWebinarController::class)
                ->except(['show'])
                ->parameters(['webinar' => 'webinar'])
                ->names('webinars');
        });

        Route::middleware('can:manage-registrations')->group(function (): void {
            Route::prefix('pendaftar')->name('registrations.')->group(function (): void {
                Route::get('/', [AdminRegistrationController::class, 'index'])->name('index');
                Route::patch('/{registration}/status', [AdminRegistrationController::class, 'updateStatus'])->name('update-status');
                Route::delete('/{registration}', [AdminRegistrationController::class, 'destroy'])->name('destroy');
            });
        });

        Route::middleware('can:manage-users')->group(function (): void {
            Route::resource('pengguna', UserController::class)
                ->except(['show'])
                ->parameters(['pengguna' => 'user'])
                ->names('users');
        });
    });
