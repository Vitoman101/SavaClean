<?php

use App\Http\Controllers\BookingConfirmationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CleanerController;
use App\Http\Controllers\ProfileController;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Welcome'));

Route::middleware('auth')->group(function () {
    // Client-only routes (restricted from cleaners)
    Route::middleware('restrict.cleaners')->group(function () {
        Route::get('/dashboard', fn () => Inertia::render('Dashboard', ['user' => auth()->user()]))->name('dashboard');
        Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
        Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');
    });
    
    // Shared routes (available to all authenticated users)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Cleaner-only routes
    Route::middleware('cleaner.only')->group(function () {
        Route::get('/cleaner/dashboard', [CleanerController::class, 'dashboard'])->name('cleaner.dashboard');
        Route::post('/cleaner/availability', [CleanerController::class, 'updateAvailability'])->name('cleaner.availability.update');
    });
});

// Ensure Filament routes are loaded outside of Inertia middleware
// This prevents Filament from being wrapped in Inertia responses

// Public booking confirmation routes (no auth required) with rate limiting
Route::middleware('throttle:10,1')->group(function () {
    Route::get('/confirm-booking/{token}', [BookingConfirmationController::class, 'confirm'])->name('booking.confirm');
    Route::get('/reject-booking/{token}', [BookingConfirmationController::class, 'reject'])->name('booking.reject');
});

// Telegram webhook (silent bot - no responses)
Route::post('/telegram/webhook', [\App\Http\Controllers\TelegramWebhookController::class, 'handle']);

// Health check endpoints (no auth required)
Route::get('/health', [\App\Http\Controllers\HealthCheckController::class, 'index']);
Route::get('/health/scheduler', [\App\Http\Controllers\HealthCheckController::class, 'scheduler']);

require __DIR__.'/auth.php';
