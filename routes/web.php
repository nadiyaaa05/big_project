<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PaketPenyewaanController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register.index');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordController::class, 'update'])->name('password.update');

    // Reset Password
    // Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])
    //     ->middleware('guest')
    //     ->name('password.reset');

    // Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])
    //     ->middleware('guest')
    //     ->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // route profil customer
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profile.update');

    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    // Katalog Peralatan
    Route::get('/katalog-peralatan', [PeralatanController::class, 'katalog'])
        ->name('customer.peralatan.index');

    Route::get('/katalog-peralatan/{peralatan}', [PeralatanController::class, 'detailCustomer'])
        ->name('customer.peralatan.show');

    // Katalog Paket Penyewaan
    Route::get('/paket-penyewaan', [PaketPenyewaanController::class, 'katalogCustomer'])
        ->name('customer.paket.index');

    // Detail Paket Penyewaan
    Route::get('/paket-penyewaan/{id}/detail', [PaketPenyewaanController::class, 'detailCustomer'])
        ->name('customer.paket.show');
    // Sewa paket
    Route::get('/paket-penyewaan/{id}/sewa', [PaketPenyewaanController::class, 'sewa'])->name('customer.paket.sewa');
    // Menyimpan transaksi penyewaan
    Route::post('/paket-penyewaan/sewa', [PaketPenyewaanController::class, 'storeSewa'])->name('customer.paket.sewa.store');

    // Riwayat Penyewaan
    Route::get('/riwayat-penyewaan', [PaketPenyewaanController::class, 'riwayat'])
        ->name('customer.riwayat.index');

    // Route::get('/transaksi-penyewaan');

    Route::resource('admin/kategori', KategoriController::class);

    Route::resource('/peralatan', PeralatanController::class);

    Route::resource('paket', PaketPenyewaanController::class);

    Route::resource('transaksi-penyewaan', TransaksiController::class);
});
