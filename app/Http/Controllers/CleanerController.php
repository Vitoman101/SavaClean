<?php

namespace App\Http\Controllers;

use App\Models\CleanerAvailability;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CleanerController extends Controller
{
    public function dashboard(): Response
    {
        $user = auth()->user();
        
        if (!$user->isCleaner()) {
            abort(403, 'Access denied. Only cleaners can access this page.');
        }

        $availabilities = CleanerAvailability::where('user_id', $user->id)
            ->get()
            ->keyBy('day_of_week');

        $weekDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $formattedAvailabilities = [];
        
        foreach ($weekDays as $day) {
            if (isset($availabilities[$day])) {
                $formattedAvailabilities[$day] = [
                    'available' => $availabilities[$day]->is_available,
                    'from' => $availabilities[$day]->from_time ? substr($availabilities[$day]->from_time, 0, 5) : '09:00',
                    'to' => $availabilities[$day]->to_time ? substr($availabilities[$day]->to_time, 0, 5) : '17:00',
                ];
            } else {
                $formattedAvailabilities[$day] = [
                    'available' => false,
                    'from' => '09:00',
                    'to' => '17:00',
                ];
            }
        }

        $assignments = Booking::where('cleaner_id', $user->id)
            ->where('status', '!=', 'completed')
            ->where('status', '!=', 'cancelled')
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('time')
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'service' => ucfirst($booking->service_type) . ' Cleaning',
                    'date' => $booking->date,
                    'time' => $booking->time,
                    'address' => $booking->address,
                    'duration' => $booking->hours ?? 2,
                ];
            });

        return Inertia::render('CleanerDashboard', [
            'user' => $user,
            'availability' => $formattedAvailabilities,
            'assignments' => $assignments,
        ]);
    }

    public function updateAvailability(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->isCleaner()) {
            abort(403, 'Access denied. Only cleaners can access this functionality.');
        }

        $validated = $request->validate([
            'availability' => 'required|array',
            'availability.*' => 'required|array',
            'availability.*.available' => 'required|boolean',
            'availability.*.from' => 'required_if:availability.*.available,true|nullable|string',
            'availability.*.to' => 'required_if:availability.*.available,true|nullable|string',
        ]);

        $weekDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        foreach ($weekDays as $day) {
            if (isset($validated['availability'][$day])) {
                $availability = $validated['availability'][$day];
                
                CleanerAvailability::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'day_of_week' => $day,
                    ],
                    [
                        'is_available' => $availability['available'],
                        'from_time' => $availability['available'] ? $this->convertToTimeFormat($availability['from']) : null,
                        'to_time' => $availability['available'] ? $this->convertToTimeFormat($availability['to']) : null,
                    ]
                );
            }
        }

        return back()->with('success', 'Availability updated successfully!');
    }

    /**
     * Show the cleaner's assignment history.
     */
    public function assignments()
    {
        $user = auth()->user();
        
        if (!$user->isCleaner()) {
            abort(403, 'Access denied. Only cleaners can access this functionality.');
        }

        // Get all assignments for this cleaner with related booking data
        $assignments = $user->bookingAssignments()
            ->with(['booking' => function ($query) {
                $query->with('city');
            }])
            ->whereHas('booking') // Ensure booking exists
            ->whereNotIn('status', ['rejected', 'expired', 'pending'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($assignment) {
                $booking = $assignment->booking;
                
                return [
                    'id' => $assignment->id,
                    'booking_id' => $booking->id,
                    'service' => $this->getServiceName($booking->service_type),
                    'service_icon' => $this->getServiceIcon($booking->service_type),
                    'date' => $booking->date instanceof Carbon ? $booking->date->format('Y-m-d') : $booking->date,
                    'time' => Carbon::createFromFormat('H:i:s', $booking->getRawOriginal('time'))->format('g:i A'),
                    'hours' => $booking->hours,
                    'address' => $booking->address,
                    'city' => $booking->city ? $booking->city->display_name : null,
                    'status' => $this->mapAssignmentStatus($assignment->status, $booking->status),
                    'customer_name' => $booking->name,
                    'customer_phone' => $booking->phone,
                    'instructions' => $booking->instructions,
                    'total_price' => $booking->total_price,
                    'currency' => $booking->city ? $booking->city->currency : 'USD',
                    'currency_symbol' => $this->getCurrencySymbol($booking->city ? $booking->city->currency : 'USD'),
                    'assigned_at' => $assignment->assigned_at->format('Y-m-d H:i'),
                    'responded_at' => $assignment->responded_at ? $assignment->responded_at->format('Y-m-d H:i') : null,
                ];
            });

        return Inertia::render('CleanerAssignments', [
            'assignments' => $assignments,
            'user' => $user
        ]);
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
     * Map assignment and booking status for cleaner view.
     */
    private function mapAssignmentStatus(string $assignmentStatus, string $bookingStatus): string
    {
        if ($assignmentStatus === 'rejected') {
            return 'Rejected';
        }
        
        if ($assignmentStatus === 'expired') {
            return 'Expired';
        }
        
        if ($assignmentStatus === 'cancelled') {
            return 'Cancelled';
        }
        
        // For accepted assignments, show the booking status
        if ($assignmentStatus === 'accepted') {
            return match($bookingStatus) {
                'confirmed' => 'Confirmed',
                'in_progress' => 'In Progress',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
                default => 'Accepted'
            };
        }
        
        return 'Pending';
    }

    /**
     * Get currency symbol based on currency code.
     */
    private function getCurrencySymbol(string $currencyCode): string
    {
        return match(strtoupper($currencyCode)) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'BAM' => 'KM', // Bosnia and Herzegovina convertible mark
            'RSD' => 'RSD', // Serbian dinar
            'HRK' => 'kn', // Croatian kuna
            'JPY' => '¥',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'CHF' => 'CHF',
            default => $currencyCode, // Fallback to currency code if symbol not found
        };
    }

    /**
     * Convert time to proper H:i format, handling both 12-hour and 24-hour formats
     */
    private function convertToTimeFormat($time)
    {
        if (!$time) {
            return null;
        }

        // If already in 24-hour format (HH:MM), return as is
        if (preg_match('/^\d{1,2}:\d{2}$/', $time)) {
            return $time;
        }

        // If in 12-hour format (H:MM AM/PM), convert to 24-hour
        if (preg_match('/^(\d{1,2}):(\d{2})\s*(AM|PM)$/i', $time, $matches)) {
            $hours = (int)$matches[1];
            $minutes = $matches[2];
            $period = strtoupper($matches[3]);

            if ($period === 'PM' && $hours !== 12) {
                $hours += 12;
            } elseif ($period === 'AM' && $hours === 12) {
                $hours = 0;
            }

            return sprintf('%02d:%s', $hours, $minutes);
        }

        // Default fallback
        return $time;
    }
}
