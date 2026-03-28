<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\Auth\AuthController;

// Root route - redirect ke dashboard jika sudah login, ke login jika belum
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Auth Routes (tidak perlu middleware auth)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Routes yang memerlukan autentikasi
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Resource routes untuk Jurnal
    Route::resource('jurnal', JurnalController::class);

    // Logout route
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
