<?php

use App\Http\Controllers\BookingConfirmationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CleanerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProfileController;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Welcome'));
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'sr'])) {
        return redirect()->back()->withCookie(cookie('locale', $locale, 60 * 24 * 365));
    }
    return redirect()->back();
})->name('language.switch');

Route::middleware('auth')->group(function () {
    // Client-only routes (restricted from cleaners)
    Route::middleware(['restrict.cleaners', 'client.verified'])->group(function () {
        Route::get('/dashboard', function () {
            $recentBookings = App\Models\Booking::where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get()
                ->map(function ($booking) {
                    return [
                        'id' => $booking->id,
                        'icon' => match($booking->service_type) {
                            'basic' => '🧹',
                            'deep' => '✨',
                            default => '🏠'
                        },
                        'title' => match($booking->service_type) {
                            'basic' => 'Basic Cleaning',
                            'deep' => 'Deep Cleaning',
                            default => 'Unknown Service'
                        },
                        'date' => $booking->date?->format('F j, Y') ?? 'Not scheduled',
                        'status' => match($booking->status) {
                            'pending' => 'Pending',
                            'pending_assignment' => 'Finding Cleaner',
                            'assigned' => 'Cleaner Assigned',
                            'confirmed' => 'Confirmed',
                            'in_progress' => 'In Progress',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                            default => 'Unknown'
                        }
                    ];
                });

            return Inertia::render('Dashboard', [
                'user' => auth()->user(),
                'recentBookings' => $recentBookings
            ]);
        })->name('dashboard');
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
        Route::get('/cleaner/assignments', [CleanerController::class, 'assignments'])->name('cleaner.assignments');
    });
});

// Ensure Filament routes are loaded outside of Inertia middleware
// This prevents Filament from being wrapped in Inertia responses

// Public booking confirmation routes (no auth required) with rate limiting
Route::middleware('throttle:10,1')->group(function () {
    Route::get('/confirm-booking/{token}', [BookingConfirmationController::class, 'confirm'])->name('booking.confirm');
    Route::get('/reject-booking/{token}', [BookingConfirmationController::class, 'reject'])->name('booking.reject');
});

// Invoice viewing with signed URLs (no auth required)
Route::get('/invoice/{invoice}', [InvoiceController::class, 'view'])
    ->name('invoice.view')
    ->middleware('signed');

// Telegram webhook (silent bot - no responses)
Route::post('/telegram/webhook', [\App\Http\Controllers\TelegramWebhookController::class, 'handle']);

// Health check endpoints (no auth required)
Route::get('/health', [\App\Http\Controllers\HealthCheckController::class, 'index']);
Route::get('/health/scheduler', [\App\Http\Controllers\HealthCheckController::class, 'scheduler']);

// API routes for availability checking
Route::middleware('auth')->group(function () {
    Route::get('/api/availability', [\App\Http\Controllers\Api\AvailabilityController::class, 'getAvailableTimeSlots']);
    Route::get('/api/city-pricing/{cityId}', [\App\Http\Controllers\Api\CityPricingController::class, 'getPricing']);
});

require __DIR__.'/auth.php';
