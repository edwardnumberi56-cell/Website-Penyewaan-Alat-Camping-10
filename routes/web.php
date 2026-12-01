<?php

use App\Http\Controllers\Admin\AlatCampingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatController;

// Halaman Publik (Katalog Alat Camping)
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/alat/{alat}', [KatalogController::class, 'show'])->name('katalog.show');

// Redirect dashboard bawaan Breeze sesuai role
Route::get('/dashboard', function () {
    return Auth::user()->role === 'admin'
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
    Route::resource('alat', AlatCampingController::class);
    Route::get('/transaksi', [TransaksiController::class, 'adminIndex'])->name('transaksi.index');
    Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');
});

Route::resource('admin/alat', AlatController::class)->names('admin.alat');

require __DIR__.'/auth.php';