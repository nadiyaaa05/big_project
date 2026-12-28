<?php

use App\Http\Controllers\Admin\DashboardController as DashboardAdminController;
// Admin Controller
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PaketPenyewaanController;
use App\Http\Controllers\Admin\PeralatanController;
use App\Http\Controllers\Admin\TransaksiPenyewaanController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
// Customer Controller
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\PaketPenyewaanController as CustomerPaketController;
use App\Http\Controllers\Customer\PeralatanController as CustomerPeralatanController;
use App\Http\Controllers\Customer\ProfilController;
use App\Http\Controllers\Customer\RiwayatTransaksiController;
use App\Http\Controllers\Customer\TransaksiPaketController;
use App\Http\Controllers\Customer\TransaksiPeralatanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CustomerController::class, 'index'])->name('landing');

Route::get('/peralatan', [CustomerPeralatanController::class, 'index'])->name('customer.peralatan.index');
Route::get('/peralatan/{id}', [CustomerPeralatanController::class, 'show'])->name('customer.peralatan.show');

Route::get('/paket', [CustomerPaketController::class, 'index'])->name('customer.paket.index');
Route::get('/paket/{id}', [CustomerPaketController::class, 'show'])->name('customer.paket.show');

Route::middleware('guest')->group(function () {
    // login
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    // register
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'update'])->name('password.update');

});

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {

    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])
        ->name('dashboard');

    // sewa peralatan

    Route::get('/peralatan/{id}/sewa', [TransaksiPeralatanController::class, 'create'])->name('peralatan.sewa');
    Route::post('/peralatan/{id}/sewa', [TransaksiPeralatanController::class, 'store'])->name('peralatan.sewa.store');

    // sewa paket
    Route::get('/paket/{id}/sewa', [TransaksiPaketController::class, 'create'])->name('paket.sewa');
    Route::post('/paket/{id}/sewa', [TransaksiPaketController::class, 'store'])->name('paket.sewa.store');

    // riwayat penyewaan
    Route::get('/riwayat-penyewaan', [RiwayatTransaksiController::class, 'index'])->name('riwayat.index');

    // profile
    Route::get('/profile', [ProfilController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfilController::class, 'update'])->name('profile.update');

});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardAdminController::class, 'index'])
        ->name('dashboard');

    Route::resource('kategori', KategoriController::class);
    Route::resource('peralatan', PeralatanController::class);
    Route::resource('paket', PaketPenyewaanController::class);
    Route::resource('transaksi', TransaksiPenyewaanController::class)->except(['update']);
    Route::put('/transaksi/{jenis}/{id}', [TransaksiPenyewaanController::class, 'update'])
        ->name('transaksi.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
