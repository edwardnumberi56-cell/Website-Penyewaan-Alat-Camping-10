<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserRoleController;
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
    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{transaksi}/payment-method', [TransaksiController::class, 'selectPaymentMethod'])->name('transaksi.payment-method');
    Route::post('/transaksi/{transaksi}/pay', [TransaksiController::class, 'pay'])->name('transaksi.pay');
    Route::post('/transaksi/{transaksi}/bayar', [TransaksiController::class, 'pay'])->name('transaksi.bayar');
    Route::get('/transaksi/{transaksi}/bukti-pembayaran', [TransaksiController::class, 'paymentProof'])->name('transaksi.payment-proof');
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
    Route::post('/transaksi/{transaksi}/payment', [TransaksiController::class, 'updatePayment'])->name('transaksi.payment');
    Route::post('/transaksi/{transaksi}/verify-payment', [TransaksiController::class, 'verifyPayment'])->name('transaksi.verify-payment');
    Route::middleware('can:manage-user-roles')->group(function () {
        Route::get('/users', [UserRoleController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserRoleController::class, 'update'])->name('users.update-role');
    });
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
    Route::get('/laporan/word', [LaporanController::class, 'word'])->name('laporan.word');
});

// Tambahan Route Khusus Petugas
Route::middleware(['auth', 'petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('alat', AlatController::class);
    Route::get('/transaksi', [TransaksiController::class, 'adminIndex'])->name('transaksi.index');
    Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');
    Route::post('/transaksi/{transaksi}/payment', [TransaksiController::class, 'updatePayment'])->name('transaksi.payment');
    Route::post('/transaksi/{transaksi}/verify-payment', [TransaksiController::class, 'verifyPayment'])->name('transaksi.verify-payment');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
    Route::get('/laporan/word', [LaporanController::class, 'word'])->name('laporan.word');
});

require __DIR__.'/auth.php';
