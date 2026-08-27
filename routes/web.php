<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\UserController;

// Halaman Publik
Route::get('/', [PageController::class, 'home'])->name('home');

// Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Sudah Login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/sewa-saya', [RentalController::class, 'myRentals'])->name('user.rentals');
    // Pengembalian Mobil
    Route::get('/pengembalian', [ReturnController::class, 'index'])->name('user.return');
    Route::post('/kembalikan-mobil', [ReturnController::class, 'process'])->name('user.return.process');
    Route::get('/invoice/{id}', [ReturnController::class, 'invoice'])->name('user.return.invoice');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('/cars', CarController::class)->except(['create', 'show', 'edit']);

    Route::get('/rentals', [RentalController::class, 'adminIndex'])->name('rentals.index');

    Route::get('/returns', [ReturnController::class, 'adminIndex'])->name('returns.index');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});
