<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\TransaksiPenyewaanController;
use Illuminate\Support\Facades\Route;
// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register.index');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    // Data Peralatan
    Route::resource('peralatan', PeralatanController::class);

    // Data Transaksi Penyewaan
    Route::resource(
        'transaksi-penyewaan',
        TransaksiPenyewaanController::class
    );

    // Kategori
    Route::get('/kategori', [KategoriController::class]);

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('kategori', KategoriController::class)
            ->except(['show']);
            });
            // Route::resource('peralatan', PeralatanController::class);
});

// Route Peralatan yang sebelumnya sudah ada