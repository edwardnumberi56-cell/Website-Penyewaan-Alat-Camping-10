<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Katalog Alat Camping)
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/alat/{alat}', [KatalogController::class, 'show'])->name('katalog.show');

// Redirect dashboard bawaan Breeze sesuai role
Route::get('/dashboard', function () {
    return in_array(Auth::user()->role, ['admin', 'petugas'], true)
        ? redirect()->route('admin.dashboard')
        : redirect()->route('transaksi.riwayat');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route Khusus Penyewa (Login)
Route::middleware('auth')->group(function () {
    Route::post('/sewa/{alat}', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/riwayat-sewa', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
    Route::post('/transaksi/{transaksi}/bayar', [TransaksiController::class, 'uploadBukti'])->name('transaksi.bayar');
    Route::get('/transaksi/{transaksi}/nota', [TransaksiController::class, 'nota'])->name('transaksi.nota');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route Khusus Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('alat', AlatController::class);
    Route::get('/transaksi', [TransaksiController::class, 'adminIndex'])->name('transaksi.index');
    Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');
});

// Tambahan Route Khusus Petugas
Route::middleware(['auth', 'petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('alat', AlatController::class);
    Route::get('/transaksi', [TransaksiController::class, 'adminIndex'])->name('transaksi.index');
    Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');
});

require __DIR__.'/auth.php';