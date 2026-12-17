<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontOfficeController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\PublicTrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Informasi Laundry "CleanWash"
|--------------------------------------------------------------------------
*/

// Pelacakan Publik / Homepage Pelanggan
Route::get('/', [PublicTrackingController::class, 'index'])->name('tracking.index');

// Autentikasi, Registrasi & Role Switcher
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/switch-role', [AuthController::class, 'switchRole'])->name('switch.role');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Sistem Aplikasi Internal (Memerlukan Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Petugas Front Office (UC-01, UC-02, UC-04)
    Route::prefix('fo')->name('fo.')->group(function () {
        Route::get('/transaksi', [FrontOfficeController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/create', [FrontOfficeController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi', [FrontOfficeController::class, 'store'])->name('transaksi.store');
        Route::get('/transaksi/{id}', [FrontOfficeController::class, 'show'])->name('transaksi.show');
        Route::post('/transaksi/{id}/timbang-ulang', [FrontOfficeController::class, 'timbangUlang'])->name('transaksi.timbangUlang');
        Route::post('/transaksi/{id}/ambil-pelunasan', [FrontOfficeController::class, 'prosesPengambilan'])->name('transaksi.ambilPelunasan');

        Route::get('/pelanggan', [FrontOfficeController::class, 'pelanggan'])->name('pelanggan.index');
        Route::post('/pelanggan', [FrontOfficeController::class, 'storePelanggan'])->name('pelanggan.store');
        Route::post('/pelanggan/{id}/toggle-tempo', [FrontOfficeController::class, 'toggleTempoPelanggan'])->name('pelanggan.toggleTempo');
    });

    // 2. Petugas Produksi (UC-03)
    Route::prefix('produksi')->name('produksi.')->group(function () {
        Route::get('/', [ProduksiController::class, 'index'])->name('index');
        Route::post('/{id}/status', [ProduksiController::class, 'updateStatus'])->name('updateStatus');
        Route::post('/{id}/laporan-kompensasi', [ProduksiController::class, 'storeLaporan'])->name('storeLaporan');
    });

    // 3. Kurir (UC-05)
    Route::prefix('kurir')->name('kurir.')->group(function () {
        Route::get('/', [KurirController::class, 'index'])->name('index');
        Route::post('/penugasan', [KurirController::class, 'store'])->name('store');
        Route::post('/{id}/status', [KurirController::class, 'updateStatus'])->name('updateStatus');
        Route::post('/stop/{stopId}/status', [KurirController::class, 'updateStop'])->name('updateStop');
    });

    // 4. Admin / Manajer
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/layanan', [AdminController::class, 'layanan'])->name('layanan.index');
        Route::post('/layanan', [AdminController::class, 'storeLayanan'])->name('layanan.store');
        Route::post('/tarif', [AdminController::class, 'storeTarif'])->name('tarif.store');

        Route::get('/voucher', [AdminController::class, 'voucher'])->name('voucher.index');
        Route::post('/voucher', [AdminController::class, 'storeVoucher'])->name('voucher.store');

        Route::get('/kompensasi', [AdminController::class, 'kompensasi'])->name('kompensasi.index');
        Route::post('/kompensasi/{id}/approve', [AdminController::class, 'approveKompensasi'])->name('kompensasi.approve');

        Route::get('/petugas', [AdminController::class, 'petugas'])->name('petugas.index');
        Route::post('/petugas', [AdminController::class, 'storePetugas'])->name('petugas.store');

        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan.index');
    });
});
