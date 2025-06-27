<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Welcome'));

Route::get('/dashboard', fn () => Inertia::render('Dashboard'));

Route::get('/booking', fn () => Inertia::render('BookingWizard'));
Route::post('/booking', fn () => back()->with('success', 'Booking submitted successfully!'))->name('booking.store');Route::post('/booking', fn () => back()->with('success', 'Booking submitted successfully!'))->name('booking.store');

Route::get('/profile', fn () => Inertia::render('Profile'))->name('profile.edit');

Route::get('/bookings', fn () => Inertia::render('BookingHistory'));

Route::middleware('auth')->group(function () {
    //Route::get('/profile', fn () => Inertia::render('Profile'))->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
