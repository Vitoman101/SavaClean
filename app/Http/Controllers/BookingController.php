<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\City;
use App\Models\User;
use App\Services\AvailabilityCacheService;
use App\Services\CleanerAssignmentService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    private AvailabilityCacheService $cacheService;

    public function __construct(AvailabilityCacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Display the booking form.
     */
    public function create(): Response
    {
        // Use cached cities for better performance
        $cities = $this->cacheService->getCachedCities();
            
        return Inertia::render('BookingWizard', [
            'cities' => $cities
        ]);
    }

    /**
     * Store a new booking.
     */
    public function store(Request $request): RedirectResponse
    {
        \Log::info("Booking store method called with data: " . json_encode($request->all()));
        
        try {
            $validated = $request->validate([
            // Step 1: Location & Time (includes city)
            'city_id' => 'required|exists:cities,id',
            'address' => 'required|string|max:255',
            'date' => 'required|date|after:today|before_or_equal:' . now()->addMonth()->format('Y-m-d'),
            'time' => 'required|string',
            'hours' => 'required|integer|min:2|max:8',
            
            // Step 2: Service Type
            'serviceType' => 'required|in:basic,deep',
            
            // Step 3: Customer Details
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'instructions' => 'nullable|string|max:1000',
            
            // Step 4: Terms
            'termsAccepted' => 'required|accepted',
        ], [
            'city_id.required' => 'Please select a city.',
            'city_id.exists' => 'Please select a valid city.',
            'date.after' => 'Bookings must be made at least one day in advance.',
            'date.before_or_equal' => 'Bookings can only be made up to one month in advance.',
        ]);

        // Final availability check to prevent race conditions
        $this->validateTimeSlotAvailability($validated);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error("Validation failed: " . json_encode($e->errors()));
            throw $e;
        }

        // Calculate pricing based on city and service type
        $city = \App\Models\City::findOrFail($validated['city_id']);
        $pricePerHour = $city->getPriceForService($validated['serviceType']);
        $totalPrice = $pricePerHour * $validated['hours'];

        // Convert time from 12-hour to 24-hour format
        $time24 = date('H:i:s', strtotime($validated['time']));

        try {
            // Create the booking
            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'city_id' => $validated['city_id'],
                'address' => $validated['address'],
                'date' => $validated['date'],
                'time' => $time24,
                'hours' => $validated['hours'],
                'service_type' => $validated['serviceType'],
                'price_per_hour' => $pricePerHour,
                'total_price' => $totalPrice,
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'instructions' => $validated['instructions'],
                'terms_accepted' => $validated['termsAccepted'],
                'status' => 'pending',
                'assignment_attempts' => 0,
                'max_assignment_attempts' => 3,
                'rejected_cleaner_ids' => [],
            ]);

            \Log::info("Booking created successfully with ID: {$booking->id}");

            // Invalidate availability cache for this date
            $this->cacheService->invalidateAvailabilityCache($validated['date']);

            // Automatically assign a cleaner
            $assignmentService = new CleanerAssignmentService();
            $assignment = $assignmentService->assignCleanerToBooking($booking);

            if ($assignment) {
                $message = 'Your booking has been submitted successfully!';
                \Log::info("Cleaner assigned successfully for booking {$booking->id}");
            } else {
                $message = 'Your booking has been submitted successfully! We are finding the best cleaner for you.';
                \Log::warning("No cleaner could be assigned for booking {$booking->id}");
            }

            return Redirect::route('bookings', [
                'success' => 1,
                'booking_id' => $booking->id,
                'cleaner_assigned' => $assignment !== null ? 1 : 0,
                'message' => urlencode($message)
            ]);

        } catch (\Exception $e) {
            \Log::error("Error creating booking: " . $e->getMessage());
            \Log::error("Stack trace: " . $e->getTraceAsString());
            
            return back()->withErrors(['error' => 'There was an error processing your booking. Please try again.'])->withInput();
        }
    }

    /**
     * Get the user's booking history.
     */
    public function index(): Response
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with('city')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'service' => [
                        'name' => $this->getServiceName($booking->service_type),
                        'icon' => $this->getServiceIcon($booking->service_type),
                    ],
                    'date' => $booking->date instanceof Carbon ? $booking->date->format('Y-m-d') : $booking->date,
                    'time' => Carbon::createFromFormat('H:i:s', $booking->getRawOriginal('time'))->format('g:i A'),
                    'hours' => $booking->hours,
                    'address' => $booking->address,
                    'city' => $booking->city ? $booking->city->display_name : null,
                    'status' => $this->mapStatus($booking->status),
                    'total' => $booking->total_price,
                    'currency' => $booking->city ? $booking->city->currency : 'USD',
                    'name' => $booking->name,
                    'phone' => $booking->phone,
                    'email' => $booking->email,
                    'instructions' => $booking->instructions,
                ];
            });

        return Inertia::render('BookingHistory', [
            'bookings' => $bookings,
            'user' => auth()->user(),
            'flash' => session()->all()
        ]);
    }

    /**
     * Get service price based on service type.
     */
    private function getServicePrice(string $serviceType): float
    {
        return match($serviceType) {
            'basic' => 30.00,
            'deep' => 45.00,
            'moveinout' => 50.00,
            default => 30.00
        };
    }

    /**
     * Get service name based on service type.
     */
    private function getServiceName(string $serviceType): string
    {
        return match($serviceType) {
            'basic' => 'Basic Cleaning',
            'deep' => 'Deep Cleaning',
            default => 'Unknown Service'
        };
    }

    /**
     * Get service icon based on service type.
     */
    private function getServiceIcon(string $serviceType): string
    {
        return match($serviceType) {
            'basic' => '🧹',
            'deep' => '✨',
            default => '🏠'
        };
    }

    /**
     * Map database status to frontend status.
     */
    private function mapStatus(string $status): string
    {
        return match($status) {
            'pending' => 'Pending',
            'pending_assignment' => 'Finding CleanPro',
            'assigned' => 'CleanPro Assigned',
            'confirmed' => 'Confirmed',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => 'Unknown'
        };
    }

    /**
     * Validate that the selected time slot still has available cleaners
     * This prevents race conditions where someone else books the same slot
     */
    private function validateTimeSlotAvailability(array $validated): void
    {
        $date = Carbon::parse($validated['date']);
        $time = Carbon::parse($validated['time']);
        $hours = $validated['hours'];
        $dayOfWeek = strtolower($date->format('l'));

        // Check if any cleaners are available for this exact time slot
        $availableCleaners = User::where('role', 'cleaner')
            ->whereHas('cleanerAvailabilities', function ($query) use ($dayOfWeek, $time, $hours) {
                $endTime = $time->copy()->addHours($hours);
                $query->where('day_of_week', $dayOfWeek)
                    ->where('is_available', true)
                    ->whereTime('from_time', '<=', $time->format('H:i:s'));
                    
                // Handle jobs that don't span midnight (end time is after start time)
                if ($endTime->format('H:i:s') >= $time->format('H:i:s')) {
                    $query->whereTime('to_time', '>=', $endTime->format('H:i:s'));
                } else {
                    // Job spans midnight - cleaner must work until at least midnight (23:59:59)
                    $query->whereTime('to_time', '>=', '23:59:59');
                }
            })
            // Exclude cleaners who already have bookings at this time (with smart 1-hour buffer)
            ->whereDoesntHave('assignedBookings', function ($query) use ($date, $time, $hours, $dayOfWeek) {
                $endTime = $time->copy()->addHours($hours);
                
                $query->where('date', $date->format('Y-m-d'))
                    ->where('status', '!=', 'cancelled')
                    ->where('status', '!=', 'completed')
                    ->where(function ($q) use ($time, $endTime, $dayOfWeek) {
                        // Smart buffer logic: only apply buffer if existing job doesn't end at availability cutoff
                        $q->where(function ($subQuery) use ($time, $endTime, $dayOfWeek) {
                            // Case 1: Direct time overlap (no buffer needed)
                            $subQuery->where(function ($directOverlap) use ($time, $endTime) {
                                $directOverlap->whereRaw('time < ?', [$endTime->format('H:i:s')])
                                           ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) > ?', [$time->format('H:i:s')]);
                            })
                            // Case 2: Buffer conflicts, but only if existing job doesn't end at availability cutoff
                            ->orWhere(function ($bufferConflict) use ($time, $endTime, $dayOfWeek) {
                                $bufferConflict->whereRaw('ADDTIME(time, SEC_TO_TIME((hours + 1) * 3600)) > ?', [$time->format('H:i:s')])
                                              ->whereRaw('time <= ?', [$endTime->format('H:i:s')])
                                              // Only apply buffer if existing job doesn't end exactly at cleaner's availability end
                                              ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) != (
                                                  SELECT to_time 
                                                  FROM cleaner_availabilities ca 
                                                  WHERE ca.user_id = users.id 
                                                  AND ca.day_of_week = ? 
                                                  AND ca.is_available = true 
                                                  LIMIT 1
                                              )', [$dayOfWeek]);
                            });
                        });
                    });
            })
            ->count();

        if ($availableCleaners === 0) {
            \Log::warning("Time slot validation failed for {$validated['date']} at {$validated['time']} - no cleaners available");
            
            throw ValidationException::withMessages([
                'time' => 'Sorry! This time slot was just taken by another customer. Please select a different time.'
            ]);
        }

        \Log::info("Time slot validation passed for {$validated['date']} at {$validated['time']} - {$availableCleaners} cleaners available");
    }
}