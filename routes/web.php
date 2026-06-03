<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TravelController;

// Autentikasi Tamu (Guest)
Route::middleware(['guest'])->group(function () {
    Route::get('/', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');

    Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
    Route::post('/register', [RegisterController::class, 'register'])->name('register');
});

// Autentikasi Pengguna Masuk (Auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [TravelController::class, 'dashboard'])->name('dashboard');
    Route::get('/explore', [TravelController::class, 'explore'])->name('explore');
    Route::post('/book', [TravelController::class, 'book'])->name('book');

    Route::get('/tickets', [TravelController::class, 'tickets'])->name('tickets');
    Route::post('/tickets/{id}/cancel', [TravelController::class, 'cancelTicket'])->name('tickets.cancel');

    Route::get('/wallet', [TravelController::class, 'wallet'])->name('wallet');
    Route::post('/wallet/topup', [TravelController::class, 'topup'])->name('wallet.topup');

    Route::get('/history', [TravelController::class, 'history'])->name('history');

    Route::get('/settings', [TravelController::class, 'settings'])->name('settings');
    Route::post('/settings/update', [TravelController::class, 'updateSettings'])->name('settings.update');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});