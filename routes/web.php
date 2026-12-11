<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\KartuStokController;

/*
 | Pembagian role (kolom idrole di tabel role):
 |   1 = staff   2 = admin   3 = customer   4 = kasir
 | Dicek lewat middleware CekRole: ->middleware('role:1,2')
 */

// Tamu (belum login)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Sudah login
Route::middleware('login')->group(function () {
    Route::get('/', function () {
        return redirect()->route(match ((int) session('user_role')) {
            4       => 'penjualan.index',
            1       => 'pengadaan.index',
            default => 'barang.index',
        });
    });
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ---- Barang: lihat (staff, admin, customer) | kelola (admin)
    Route::middleware('role:1,2,3')->group(function () {
        Route::resource('barang', BarangController::class)->only(['index']);
    });
    Route::middleware('role:1,2,4')->group(function () {
        Route::resource('kartustok', KartuStokController::class)->only(['index']);
    });
    Route::middleware('role:2')->group(function () {
        Route::resource('barang', BarangController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });

    // ---- Satuan & Vendor: lihat (staff, admin) | kelola (admin)
    foreach (['satuan' => SatuanController::class, 'vendor' => VendorController::class] as $menu => $controller) {
        Route::middleware('role:1,2')->group(function () use ($menu, $controller) {
            Route::resource($menu, $controller)->only(['index']);
        });
        Route::middleware('role:2')->group(function () use ($menu, $controller) {
            Route::resource($menu, $controller)->only(['create', 'store', 'edit', 'update', 'destroy']);
        });
    }

    // ---- Margin Penjualan, Role, User: admin saja
    Route::middleware('role:2')->group(function () {
        Route::resource('marginpenjualan', MarginPenjualanController::class)->except(['show']);
        Route::resource('role', RoleController::class)->except(['show']);
        Route::resource('user', UserController::class)->except(['show']);
    });

    // ---- Penjualan
    // buat/ubah transaksi (admin, kasir)
    Route::middleware('role:2,4')->group(function () {
        Route::get('penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
        Route::post('penjualan/{id}/detail', [PenjualanController::class, 'tambahDetail'])->name('penjualan.detail');
    });
    // beli (admin, kasir, customer lewat katalog barang)
    Route::middleware('role:2,3,4')->group(function () {
        Route::post('penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
        Route::get('penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
        Route::get('penjualan/{id}', [PenjualanController::class, 'show'])->name('penjualan.show');
    });
    // customer hanya melihat transaksinya sendiri (dicek di controller)

    // ---- Pengadaan (staff, admin)
    Route::middleware('role:1,2')->group(function () {
        Route::get('pengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
        Route::get('pengadaan/create', [PengadaanController::class, 'create'])->name('pengadaan.create');
        Route::post('pengadaan', [PengadaanController::class, 'store'])->name('pengadaan.store');
        Route::get('pengadaan/{id}', [PengadaanController::class, 'show'])->name('pengadaan.show');
        Route::post('pengadaan/{id}/detail', [PengadaanController::class, 'tambahDetail'])->name('pengadaan.detail');
        Route::post('pengadaan/{id}/status', [PengadaanController::class, 'ubahStatus'])->name('pengadaan.status');
    });

    // ---- Penerimaan (staff, admin)
    Route::middleware('role:1,2')->group(function () {
        Route::get('penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
        Route::get('penerimaan/create', [PenerimaanController::class, 'create'])->name('penerimaan.create');
        Route::post('penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');
        Route::get('penerimaan/{id}', [PenerimaanController::class, 'show'])->name('penerimaan.show');
        Route::post('penerimaan/{id}/detail', [PenerimaanController::class, 'tambahDetail'])->name('penerimaan.detail');
    });
});
