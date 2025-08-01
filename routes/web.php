<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\EksporDataController;
use App\Http\Controllers\KelompokController;

use App\Http\Controllers\Peternak\DashboardController as PeternakDashboard;
use App\Http\Controllers\Peternak\ProfilController as ProfilPeternakController;

use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\ManajerAkunController;
use App\Http\Controllers\Admin\LihatLaporanController;
use App\Http\Controllers\Admin\ProfilController as ProfilAdminController;

use App\Http\Controllers\Petugas\ProfilController as ProfilPetugasController;
use App\Http\Controllers\Petugas\DashboardPetugasController;
use App\Http\Controllers\Petugas\ValidasiLaporanController;

// require base_path('routes/debug.php');

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Peternak routes
Route::middleware(['auth:pengguna', 'checkrole:peternak'])->prefix('peternak')->name('peternak.')->group(function () {
    Route::get('/dashboard', [PeternakDashboard::class, 'index'])->name('dashboard');
    
    // Profil routes
    Route::get('/profil/saya', [ProfilPeternakController::class, 'saya'])->name('profil.saya');
    Route::get('/profil/kelompok', [ProfilPeternakController::class, 'kelompok'])->name('profil.kelompok');
    Route::put('/profil/update', [ProfilPeternakController::class, 'updateProfil'])->name('profil.update');
    Route::put('/password/update', [ProfilPeternakController::class, 'updatePassword'])->name('password.update');
    Route::put('/kelompok/update', [ProfilPeternakController::class, 'updateKelompok'])->name('kelompok.update');
    Route::post('/anggota', [ProfilPeternakController::class, 'storeAnggota'])->name('anggota.store');
    Route::delete('/anggota/{id}', [ProfilPeternakController::class, 'destroyAnggota'])->name('anggota.destroy');

    Route::resource('laporan', LaporanController::class);
});

// Admin Routes
Route::middleware(['auth:pengguna', 'checkrole:admin'])->prefix('admin')->group(function () {
    // Route dashboard
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard/chart-data', [DashboardAdminController::class, 'getChartDataAjax'])->name('admin.dashboard.chart-data');

    // Route untuk Lihat Laporan
    Route::get('/kelompok/{id}/laporan', [LihatLaporanController::class, 'index'])
    ->name('admin.laporan.index');

    // Route Profil Saya (Admin)
    Route::get('/profil', [ProfilAdminController::class, 'profil'])->name('admin.profil');
    Route::put('/profil/update', [ProfilAdminController::class, 'updateProfil'])->name('admin.profil.update');
    Route::put('/password/update', [ProfilAdminController::class, 'updatePassword'])->name('admin.password.update'); 

    // Route Manajer Akun
    Route::get('/manajer-akun', [ManajerAkunController::class, 'index'])->name('admin.manajer-akun.index');
    Route::post('/manajer-akun', [ManajerAkunController::class, 'store'])->name('admin.manajer-akun.store');
    Route::get('/manajer-akun/create', [ManajerAkunController::class, 'create'])->name('admin.manajer-akun.create');
    Route::delete('/manajer-akun/{id}', [ManajerAkunController::class, 'destroy'])->name('admin.manajer-akun.destroy');

});

// Petugas Routes
Route::middleware(['auth:pengguna', 'checkrole:petugas'])->prefix('petugas')->group(function () {
    // Route Dashboard
    Route::get('/dashboard', [DashboardPetugasController::class, 'index'])->name('petugas.dashboard');

    // Route Validasi Laporan
    Route::get('/validasi-laporan/{laporan}', [ValidasiLaporanController::class, 'show'])->name('validasi.laporan.show');
    Route::post('/validasi-laporan/{laporan}', [ValidasiLaporanController::class, 'store'])->name('validasi.laporan.store');

    // Routes Profil Saya (Petugas)
    Route::get('/profil', [ProfilPetugasController::class, 'profil'])->name('petugas.profil');
    Route::put('/profil/update', [ProfilPetugasController::class, 'updateProfil'])->name('petugas.profil.update');
    Route::put('/password/update', [ProfilPetugasController::class, 'updatePassword'])->name('petugas.password.update');
});

// Routes Bersama (Admin, Petugas)
Route::middleware(['auth:pengguna', 'checkrole:admin,petugas'])->group(function () {
    // Route ekspor data
    Route::get('/ekspor-data', [EksporDataController::class, 'index'])->name('ekspor.index');
    Route::get('/ekspor-data/years', [EksporDataController::class, 'getYears'])->name('ekspor.years');
    Route::post('/ekspor-data/kelompok', [EksporDataController::class, 'eksporKelompok'])->name('ekspor.kelompok');
    Route::post('/ekspor-data/rekap-semua', [EksporDataController::class, 'eksporRekapSemua'])->name('ekspor.rekap-semua');
    Route::post('/ekspor-data/rekap-per-kelompok', [EksporDataController::class, 'eksporRekapPerKelompok'])->name('ekspor.rekap-per-kelompok');
    Route::post('/ekspor-data/akun', [EksporDataController::class, 'eksporAkun'])->name('ekspor.akun');

    // Route lihat kelompok peternak (admin dan petugas)
    Route::get('/kelompok', [KelompokController::class, 'index'])->name('kelompok.index');
    Route::get('/kelompok/{id}', [KelompokController::class, 'show'])->name('kelompok.show');
    Route::get('/kelompok/{id}/detail-bantuan', [KelompokController::class, 'getDetailBantuan'])->name('kelompok.detail-bantuan');
    
    // Routes lihat kelompok peternak (khusus admin)
    Route::middleware(['checkrole:admin'])->group(function () {
        Route::get('/kelompok/{id}/edit', [KelompokController::class, 'edit'])->name('kelompok.edit');
        Route::put('/kelompok/{id}', [KelompokController::class, 'update'])->name('kelompok.update');
        Route::delete('/kelompok/{id}', [KelompokController::class, 'destroy'])->name('kelompok.destroy');
        Route::delete('/anggota/{id}', [KelompokController::class, 'deleteAnggota'])->name('anggota.destroy');
        Route::get('/kelompok/{id}/tahun-anggaran/create', [KelompokController::class, 'createTahunAnggaran'])->name('kelompok.create-tahun-anggaran');
        Route::post('/kelompok/{id}/tahun-anggaran', [KelompokController::class, 'storeTahunAnggaran'])->name('kelompok.store-tahun-anggaran');
    });
});

// Route::get('/test-role', function () {
//     return 'Masuk';
// })->middleware(['auth:pengguna', 'role:admin']);