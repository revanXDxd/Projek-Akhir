<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;

// Public routes (tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/court/{id}', [CourtController::class, 'show'])->name('court.detail');
Route::post('/court/{id}/booking', [CourtController::class, 'booking'])->name('court.booking');

// Admin routes
Route::prefix('admin')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    
    // Protected routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        
        // Court CRUD
        Route::resource('courts', DashboardController::class)->except(['show']);
        
        // Bookings
        Route::get('/bookings', [DashboardController::class, 'bookings'])->name('admin.bookings');
        Route::delete('/bookings/{id}', [DashboardController::class, 'destroyBooking'])->name('admin.bookings.destroy');
    });
});