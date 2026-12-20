<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;

Route::get('/', [CustomerController::class, 'home'])->name('home');
Route::get('/katalog', [CustomerController::class, 'catalog'])->name('catalog');
Route::get('/booking', [CustomerController::class, 'createBooking'])->name('booking.create');
Route::post('/booking', [CustomerController::class, 'storeBooking'])->name('booking.store');
Route::get('/dashboard-saya', [CustomerController::class, 'dashboard'])->name('dashboard');
Route::get('/informasi', [CustomerController::class, 'info'])->name('info');

Route::get('/', [CustomerController::class, 'home'])->name('home');
Route::get('/katalog', [CustomerController::class, 'catalog'])->name('catalog');
Route::get('/paket', [CustomerController::class, 'packages'])->name('packages');
Route::get('/supir', [CustomerController::class, 'drivers'])->name('drivers');
Route::get('/booking', [CustomerController::class, 'createBooking'])->name('booking.create');
Route::post('/booking', [CustomerController::class, 'storeBooking'])->name('booking.store');
Route::get('/dashboard-saya', [CustomerController::class, 'dashboard'])->name('dashboard');
Route::get('/informasi', [CustomerController::class, 'info'])->name('info');