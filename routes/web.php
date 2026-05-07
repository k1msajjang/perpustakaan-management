<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\SiswaDashboardController;

// ── Auth (guest only) ────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

// ── Admin only ───────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('user', UserController::class);
    Route::get('denda', [DendaController::class, 'index'])->name('denda.index');
    Route::post('peminjaman/{peminjaman}/clear', [PeminjamanController::class, 'clearStatus'])
        ->name('peminjaman.clearStatus');
});

// ── Admin + Petugas ──────────────────────────────────────────
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/', [PerpusController::class, 'dashboard'])->name('dashboard');
    Route::resource('buku', BukuController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('peminjaman', PeminjamanController::class);

    Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('pembayaran/{peminjaman}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('pembayaran/{peminjaman}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::post('pembayaran/{peminjaman}/kembalikan', [PembayaranController::class, 'kembalikan'])->name('pembayaran.kembalikan');
});

// ── Siswa only ───────────────────────────────────────────────
Route::middleware(['auth', 'role:siswa'])->prefix('portal')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/katalog', [SiswaDashboardController::class, 'katalog'])->name('katalog');
    Route::get('/riwayat', [SiswaDashboardController::class, 'riwayat'])->name('riwayat');
    Route::post('/pinjam/{buku}', [PeminjamanController::class, 'pinjam'])->name('pinjam');
});