<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfilHimaController;
use App\Http\Controllers\Admin\PengurusController;
use App\Http\Controllers\Admin\ProgramKerjaController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\FotoController;
use App\Http\Controllers\Admin\ArtikelEdukasiController as AdminArtikelController;
use App\Http\Controllers\Admin\KritikSaranController as AdminKritikController;
use App\Http\Controllers\Admin\AkunAdminController;
use App\Http\Controllers\Publik\BerandaController;
use App\Http\Controllers\Publik\TentangController;
use App\Http\Controllers\Publik\ProgramKerjaController as PublikProkerController;
use App\Http\Controllers\Publik\BeritaController;
use App\Http\Controllers\Publik\AgendaController;
use App\Http\Controllers\Publik\GaleriController;
use App\Http\Controllers\Publik\EdukasiController;
use App\Http\Controllers\Publik\KontakController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

// Beranda
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Tentang HIMA
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');

// Program Kerja
Route::get('/program-kerja', [PublikProkerController::class, 'index'])->name('program-kerja.index');
Route::get('/program-kerja/{slug}', [PublikProkerController::class, 'show'])->name('program-kerja.show');

// Berita & Pengumuman
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

// Agenda Kegiatan
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agenda/kalender', [AgendaController::class, 'kalender'])->name('agenda.kalender');

// Galeri
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/galeri/{slug}', [GaleriController::class, 'show'])->name('galeri.show');

// Edukasi Kesehatan
Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');
Route::get('/edukasi/{slug}', [EdukasiController::class, 'show'])->name('edukasi.show');

// Kontak & Kritik Saran
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::post('/kontak/kirim', [KontakController::class, 'kirim'])
    ->middleware(['throttle:10,1'])
    ->name('kontak.kirim');

/*
|--------------------------------------------------------------------------
| AUTENTIKASI (Laravel Breeze - Login saja)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| PANEL ADMIN (dilindungi middleware auth + admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profil HIMA
    Route::get('/profil', [ProfilHimaController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilHimaController::class, 'update'])->name('profil.update');

    // Pengurus
    Route::resource('pengurus', PengurusController::class)->parameters(['pengurus' => 'pengurus']);

    // Program Kerja
    Route::resource('program-kerja', ProgramKerjaController::class)->parameters(['program-kerja' => 'programKerja']);

    // Berita
    Route::resource('berita', AdminBeritaController::class)->parameters(['berita' => 'berita']);

    // Agenda
    Route::resource('agenda', AdminAgendaController::class)->parameters(['agenda' => 'agenda']);

    // Galeri Album & Foto
    Route::resource('album', AlbumController::class)->parameters(['album' => 'album']);
    Route::post('/album/{album}/foto', [FotoController::class, 'store'])->name('foto.store');
    Route::delete('/foto/{foto}', [FotoController::class, 'destroy'])->name('foto.destroy');
    Route::patch('/foto/{foto}/sampul', [FotoController::class, 'setSampul'])->name('foto.sampul');

    // Edukasi
    Route::resource('edukasi', AdminArtikelController::class)->parameters(['edukasi' => 'edukasi']);

    // Kritik Saran
    Route::get('/kritik-saran', [AdminKritikController::class, 'index'])->name('kritik-saran.index');
    Route::patch('/kritik-saran/{id}/baca', [AdminKritikController::class, 'tandaiBaca'])->name('kritik-saran.baca');
    Route::delete('/kritik-saran/{id}', [AdminKritikController::class, 'destroy'])->name('kritik-saran.destroy');

    // Akun Admin
    Route::get('/akun', [AkunAdminController::class, 'index'])->name('akun.index');
    Route::put('/akun/password', [AkunAdminController::class, 'gantiPassword'])->name('akun.password');
    Route::post('/akun', [AkunAdminController::class, 'store'])->name('akun.store');
    Route::delete('/akun/{user}', [AkunAdminController::class, 'destroy'])->name('akun.destroy');
});
