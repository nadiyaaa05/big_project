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
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
        ->middleware('guest')
        ->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->middleware('guest')
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])
        ->middleware('guest')
        ->name('password.reset');

    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])
        ->middleware('guest')
        ->name('password.update');
});

// Route::middleware('auth')->group(function () {
//     Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
// });

// Route::middleware('auth')->group(function () {});

Route::middleware('auth')->group(function () {
    // Route::get('/', function () {
    //     return view('customer.dashboard');
    // })->name('customer.dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // route profil customer
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profile.update');

    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::resource('admin/kategori', KategoriController::class);
    // Route::get('/kategori', [KategoriController::class]);

    // Route::prefix('admin')->name('admin.')->group(function () {
    // Route::resource('kategori', KategoriController::class);
    // });
    Route::resource('/peralatan', PeralatanController::class);

    Route::resource('paket', PaketPenyewaanController::class);

    Route::resource('transaksi', TransaksiController::class);

    // Route::resource('paket-penyewaan', PaketPenyewaanController::class);

    Route::resource('transaksi', TransaksiController::class);
});

// Route::resource('peralatan', PeralatanController::class);
