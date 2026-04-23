<?php

/**
 * ==========================================================================
 *  SIM KLINIK - Web Routes
 * --------------------------------------------------------------------------
 *  Semua route dikelompokkan berdasarkan role (Admin, Dokter, Apoteker,
 *  Pasien) dan dilindungi middleware `auth` + `role:<nama>`.
 * ==========================================================================
 */

use Illuminate\Support\Facades\Route;

// --- Controllers: Public ---
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// --- Controllers: Admin ---
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LaporanController;

// --- Controllers: Dokter ---
use App\Http\Controllers\Dokter\DashboardController as DokterDashboardController;
use App\Http\Controllers\Dokter\RekamMedisController;
use App\Http\Controllers\Dokter\ResepController;
use App\Http\Controllers\Dokter\JadwalController;

// --- Controllers: Apoteker ---
use App\Http\Controllers\Apoteker\DashboardController as ApotekerDashboardController;
use App\Http\Controllers\Apoteker\ObatController;
use App\Http\Controllers\Apoteker\ResepApotekerController;

// --- Controllers: Pasien ---
use App\Http\Controllers\Pasien\DashboardController as PasienDashboardController;
use App\Http\Controllers\Pasien\ReservasiController;
use App\Http\Controllers\Pasien\RiwayatController;


/*
|--------------------------------------------------------------------------
| 1) PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');


/*
|--------------------------------------------------------------------------
| 2) ADMIN ROUTES
|--------------------------------------------------------------------------
| Admin TIDAK memiliki akses ke route rekam-medis.
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class);
        Route::get('/laporan/kunjungan',    [LaporanController::class, 'kunjungan'])->name('laporan.kunjungan');
        Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
    });


/*
|--------------------------------------------------------------------------
| 3) DOKTER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:dokter'])
    ->prefix('dokter')
    ->name('dokter.')
    ->group(function () {
        Route::get('/dashboard', [DokterDashboardController::class, 'index'])->name('dashboard');

        // Rekam Medis (Mini EMR) - core fitur dokter
        Route::get   ('/rekam-medis',            [RekamMedisController::class, 'index'])->name('rekam-medis.index');
        Route::post  ('/rekam-medis',            [RekamMedisController::class, 'store'])->name('rekam-medis.store');
        Route::get   ('/rekam-medis/{id}/edit',  [RekamMedisController::class, 'edit'])->name('rekam-medis.edit');
        Route::put   ('/rekam-medis/{id}',       [RekamMedisController::class, 'update'])->name('rekam-medis.update');
        Route::get   ('/rekam-medis/{id}/print', [RekamMedisController::class, 'printForm'])->name('rekam-medis.print');
        Route::delete('/rekam-medis/{id}',       [RekamMedisController::class, 'destroy'])->name('rekam-medis.destroy');

        // Resep
        Route::get ('/resep/create/{rekamMedisId}', [ResepController::class, 'create'])->name('resep.create');
        Route::post('/resep',                       [ResepController::class, 'store'])->name('resep.store');

        // Jadwal praktik
        Route::resource('jadwal', JadwalController::class);
    });


/*
|--------------------------------------------------------------------------
| 4) APOTEKER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:apoteker'])
    ->prefix('apoteker')
    ->name('apoteker.')
    ->group(function () {
        Route::get('/dashboard', [ApotekerDashboardController::class, 'index'])->name('dashboard');
        Route::resource('obat', ObatController::class);
        Route::get ('/resep',              [ResepApotekerController::class, 'index'])->name('resep.index');
        Route::post('/resep/{id}/status',  [ResepApotekerController::class, 'updateStatus'])->name('resep.status');
    });


/*
|--------------------------------------------------------------------------
| 5) PASIEN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pasien'])
    ->prefix('pasien')
    ->name('pasien.')
    ->group(function () {
        Route::get('/dashboard', [PasienDashboardController::class, 'index'])->name('dashboard');

        Route::get ('/jadwal-dokter', [ReservasiController::class, 'jadwalDokter'])->name('jadwal');
        Route::get ('/reservasi',     [ReservasiController::class, 'index'])->name('reservasi.index');
        Route::post('/reservasi',     [ReservasiController::class, 'store'])->name('reservasi.store');
        Route::delete('/reservasi/{id}', [ReservasiController::class, 'cancel'])->name('reservasi.cancel');

        // Riwayat EMR (READ-ONLY)
        Route::get('/riwayat',      [RiwayatController::class, 'index'])->name('riwayat');
        Route::get('/riwayat/{id}', [RiwayatController::class, 'show'])->name('riwayat.show');
    });
