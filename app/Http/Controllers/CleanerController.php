<?php

namespace App\Http\Controllers;

use App\Models\CleanerAvailability;
use App\Models\Booking;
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
                    'from' => $availabilities[$day]->from_time ? $availabilities[$day]->from_time->format('H:i') : '09:00',
                    'to' => $availabilities[$day]->to_time ? $availabilities[$day]->to_time->format('H:i') : '17:00',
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
            'availability.*.from' => 'required_if:availability.*.available,true|string',
            'availability.*.to' => 'required_if:availability.*.available,true|string',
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
                        'from_time' => $availability['available'] ? $availability['from'] : null,
                        'to_time' => $availability['available'] ? $availability['to'] : null,
                    ]
                );
            }
        }

        return back()->with('success', 'Availability updated successfully!');
    }
}
