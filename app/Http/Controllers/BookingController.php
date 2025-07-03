<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\CleanerAssignmentService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    /**
     * Display the booking form.
     */
    public function create(): Response
    {
        return Inertia::render('BookingWizard');
    }

    /**
     * Store a new booking.
     */
    public function store(Request $request): RedirectResponse
    {
        \Log::info("Booking store method called with data: " . json_encode($request->all()));
        
        try {
            $validated = $request->validate([
            // Step 1: Location & Time
            'address' => 'required|string|max:255',
            'date' => 'required|date|after:today|before_or_equal:' . now()->addMonth()->format('Y-m-d'),
            'time' => 'required|string',
            'hours' => 'required|integer|min:2|max:8',
            
            // Step 2: Service Type
            'serviceType' => 'required|in:basic,deep,moveinout',
            
            // Step 3: Customer Details
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'instructions' => 'nullable|string|max:1000',
            
            // Step 4: Terms
            'termsAccepted' => 'required|accepted',
        ], [
            'date.after' => 'Bookings must be made at least one day in advance.',
            'date.before_or_equal' => 'Bookings can only be made up to one month in advance.',
        ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error("Validation failed: " . json_encode($e->errors()));
            throw $e;
        }

        // Calculate pricing based on service type
        $pricePerHour = $this->getServicePrice($validated['serviceType']);
        $totalPrice = $pricePerHour * $validated['hours'];

        // Convert time from 12-hour to 24-hour format
        $time24 = date('H:i:s', strtotime($validated['time']));

        try {
            // Create the booking
            $booking = Booking::create([
                'user_id' => $request->user()->id,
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
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'service' => [
                        'name' => $this->getServiceName($booking->service_type),
                        'icon' => $this->getServiceIcon($booking->service_type),
                    ],
                    'date' => $booking->date->format('Y-m-d'),
                    'time' => Carbon::createFromFormat('H:i:s', $booking->getRawOriginal('time'))->format('g:i A'),
                    'hours' => $booking->hours,
                    'address' => $booking->address,
                    'status' => $this->mapStatus($booking->status),
                    'total' => $booking->total_price,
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
            'moveinout' => 'Move-in/Move-out',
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
            'moveinout' => '📦',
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
            'pending_assignment' => 'Finding Cleaner',
            'assigned' => 'Cleaner Assigned',
            'confirmed' => 'Confirmed',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => 'Unknown'
        };
    }
}