<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// FRONTEND PELANGGAN
Route::get('/', [CustomerController::class, 'home'])->name('home');
Route::get('/katalog', [CustomerController::class, 'catalog'])->name('catalog');
Route::get('/paket', [CustomerController::class, 'packages'])->name('packages');
Route::get('/supir', [CustomerController::class, 'drivers'])->name('drivers');
Route::get('/informasi', [CustomerController::class, 'info'])->name('info');
Route::post('/informasi/kontak', [CustomerController::class, 'storeContact'])->name('contact.store');

// Route khusus pelanggan yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/booking', [CustomerController::class, 'createBooking'])
        ->name('booking.create');

    Route::post('/booking', [CustomerController::class, 'storeBooking'])
        ->name('booking.store');

    Route::post('/booking/{penyewaan}/pembayaran', [CustomerController::class, 'storePayment'])
        ->name('booking.payment.store');

    Route::get('/dashboard-saya', [CustomerController::class, 'dashboard'])
        ->name('dashboard');
});

// BACKEND ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // Pengelolaan Mobil
        Route::get('/mobil', [AdminController::class, 'cars'])
            ->name('cars');

        Route::post('/mobil', [AdminController::class, 'storeCar'])
            ->name('cars.store');

        Route::put('/mobil/{mobil}', [AdminController::class, 'updateCar'])
            ->name('cars.update');

        Route::patch('/mobil/{mobil}/populer', [AdminController::class, 'toggleCarPopular'])
            ->name('cars.popular');

        Route::delete('/mobil/{mobil}', [AdminController::class, 'destroyCar'])
            ->name('cars.destroy');

        // Pengelolaan sopir
        Route::get('/sopir', [AdminController::class, 'drivers'])->name('drivers');
        Route::post('/sopir', [AdminController::class, 'storeDriver'])->name('drivers.store');
        Route::put('/sopir/{sopir}', [AdminController::class, 'updateDriver'])->name('drivers.update');
        Route::delete('/sopir/{sopir}', [AdminController::class, 'destroyDriver'])->name('drivers.destroy');

        // Pengelolaan Penyewaan
        Route::get('/penyewaan', [AdminController::class, 'bookings'])
            ->name('bookings');

        Route::patch('/penyewaan/{penyewaan}/status', [AdminController::class, 'updateBookingStatus'])
            ->name('booking.status');

        // Pengelolaan Pembayaran
        Route::get('/pembayaran', [AdminController::class, 'payments'])
            ->name('payments');

        Route::patch('/pembayaran/{pembayaran}/verify', [AdminController::class, 'verifyPayment'])
            ->name('payment.verify');

        // Pengelolaan Pelanggan
        Route::get('/pelanggan', [AdminController::class, 'customers'])
            ->name('customers');

        // Pesan Kontak
        Route::patch('/kontak/{kontak}/baca', [AdminController::class, 'markMessageRead'])
            ->name('contact.read');

        // Laporan
        Route::get('/laporan', [AdminController::class, 'reports'])
            ->name('reports');

        // Pengaturan
        Route::get('/pengaturan', [PengaturanController::class, 'index'])
            ->name('settings');

        Route::put('/pengaturan', [PengaturanController::class, 'update'])
            ->name('settings.update');
    });

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [RegisterController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.process');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
