
<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
// Authentication Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\CustomerController;
// Customer Controllers
use App\Http\Controllers\DashboardController;
// Admin / Shared Controllers
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PaketPenyewaanController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Tanpa Login)
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', [CustomerController::class, 'index'])
    ->name('landing');

// Katalog Paket Penyewaan
Route::get('/paket-penyewaan', [PaketPenyewaanController::class, 'katalogCustomer'])
    ->name('paket.index');

// Detail Paket Penyewaan
Route::get('/paket-penyewaan/{id}/detail', [PaketPenyewaanController::class, 'detailCustomer'])
    ->name('paket.show');

// Katalog Peralatan
Route::get('/katalog-peralatan', [PeralatanController::class, 'katalog'])
    ->name('customer.peralatan.index');

// Detail Peralatan
Route::get('/katalog-peralatan/{peralatan}', [PeralatanController::class, 'detailCustomer'])
    ->name('customer.peralatan.show');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register.index');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    // Login
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');

    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])
        ->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordController::class, 'update'])
        ->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Wajib Login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Customer Routes
    |--------------------------------------------------------------------------
    */

    Route::prefix('customer')
        ->name('customer.')
        ->group(function () {

            // Dashboard Customer
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            // Profil Customer
            Route::get('/profil', [ProfilController::class, 'edit'])
                ->name('profile.edit');

            Route::put('/profil', [ProfilController::class, 'update'])
                ->name('profile.update');

            Route::get('/peralatan/{id}/sewa', [PeralatanController::class, 'sewa'])
                ->name('peralatan.sewa');

            Route::post('/peralatan/sewa', [PeralatanController::class, 'storeSewa'])
                ->name('peralatan.sewa.store');

            // Form Sewa Paket
            Route::get('/paket-penyewaan/{id}/sewa', [PaketPenyewaanController::class, 'sewa'])
                ->name('paket.sewa');

            // Simpan Transaksi Paket
            Route::post('/paket-penyewaan/sewa', [PaketPenyewaanController::class, 'storeSewa'])
                ->name('paket.sewa.store');

            // Riwayat Penyewaan
            Route::get('/riwayat-penyewaan', [PaketPenyewaanController::class, 'riwayat'])
                ->name('riwayat.index');

            // Tambahkan route penyewaan peralatan di sini
            // jika fitur penyewaan peralatan sudah dibuat.
        });

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')
        ->name('admin.')
        // Tambahkan middleware role admin jika sudah tersedia.
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            // CRUD Kategori
            Route::resource('kategori', KategoriController::class);

            // CRUD Peralatan
            Route::resource('peralatan', PeralatanController::class);

            // CRUD Paket Penyewaan
            Route::resource('paket', PaketPenyewaanController::class);

            // Kelola Transaksi Penyewaan
            Route::resource('transaksi-penyewaan', TransaksiController::class);
        });
});
