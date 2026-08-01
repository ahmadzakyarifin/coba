<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KegiatanController as AdminKegiatanController;
use App\Http\Controllers\Admin\PengurusController as AdminPengurusController;
use App\Http\Controllers\Admin\PesanKontakController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\BeritaController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\KegiatanController;
use App\Http\Controllers\Public\KontakController;
use App\Http\Controllers\Public\PengurusController;
use App\Http\Controllers\Public\TentangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [TentangController::class, 'index'])->name('public.tentang');
Route::get('/berita', [BeritaController::class, 'index'])->name('public.berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('public.berita.show');
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('public.kegiatan.index');
Route::get('/kegiatan/{slug}', [KegiatanController::class, 'show'])->name('public.kegiatan.show');
Route::get('/kepengurusan', [PengurusController::class, 'index'])->name('public.kepengurusan');
Route::get('/kontak', [KontakController::class, 'index'])->name('public.kontak');

Route::post('/kontak', [KontakController::class, 'store'])
    ->middleware('throttle:5,1') // maks 5 pesan per menit per IP
    ->name('public.kontak.store');

/*
|--------------------------------------------------------------------------
| Panel Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Pengaturan Website
    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Slider
    Route::resource('sliders', SliderController::class)->except(['show'])->parameters(['sliders' => 'slider']);
    Route::patch('sliders/{slider}/toggle', [SliderController::class, 'toggle'])->name('sliders.toggle');
    Route::patch('sliders/{id}/restore', [SliderController::class, 'restore'])->name('sliders.restore');
    Route::delete('sliders/{id}/force', [SliderController::class, 'forceDelete'])->name('sliders.force-delete');

    // Berita
    Route::resource('berita', AdminBeritaController::class)->except(['show'])->parameters(['berita' => 'berita']);
    Route::patch('berita/{berita}/toggle-publish', [AdminBeritaController::class, 'togglePublish'])->name('berita.toggle-publish');
    Route::patch('berita/{id}/restore', [AdminBeritaController::class, 'restore'])->name('berita.restore');
    Route::delete('berita/{id}/force', [AdminBeritaController::class, 'forceDelete'])->name('berita.force-delete');

    // Kegiatan
    Route::resource('kegiatan', AdminKegiatanController::class)->except(['show'])->parameters(['kegiatan' => 'kegiatan']);
    Route::patch('kegiatan/{kegiatan}/toggle-publish', [AdminKegiatanController::class, 'togglePublish'])->name('kegiatan.toggle-publish');
    Route::patch('kegiatan/{id}/restore', [AdminKegiatanController::class, 'restore'])->name('kegiatan.restore');
    Route::delete('kegiatan/{id}/force', [AdminKegiatanController::class, 'forceDelete'])->name('kegiatan.force-delete');

    // Pengurus
    Route::resource('pengurus', AdminPengurusController::class)->except(['show'])->parameters(['pengurus' => 'pengurus']);
    Route::patch('pengurus/{pengurus}/toggle-active', [AdminPengurusController::class, 'toggleActive'])->name('pengurus.toggle-active');
    Route::patch('pengurus/{id}/restore', [AdminPengurusController::class, 'restore'])->name('pengurus.restore');
    Route::delete('pengurus/{id}/force', [AdminPengurusController::class, 'forceDelete'])->name('pengurus.force-delete');

    // Pesan Kontak
    Route::get('pesan-kontak', [PesanKontakController::class, 'index'])->name('kontak.index');
    Route::get('pesan-kontak/{pesan}', [PesanKontakController::class, 'show'])->name('kontak.show');
    Route::patch('pesan-kontak/{pesan}/response', [PesanKontakController::class, 'updateResponse'])->name('kontak.response');
    Route::patch('pesan-kontak/{pesan}/toggle-read', [PesanKontakController::class, 'toggleRead'])->name('kontak.toggle-read');
    Route::delete('pesan-kontak/{pesan}', [PesanKontakController::class, 'destroy'])->name('kontak.destroy');

    // Manajemen Pengguna (Super Admin)
    Route::resource('users', UserController::class)->except(['show']);
    Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');

    // Log Aktivitas (Super Admin)
    Route::get('activity-log', [ActivityLogController::class, 'index'])
        ->middleware('superadmin')
        ->name('activity-log.index');
});

/*
|--------------------------------------------------------------------------
| Profil (Breeze)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
