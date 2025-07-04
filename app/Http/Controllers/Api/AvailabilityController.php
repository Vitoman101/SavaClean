<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CleanerAssignmentService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    /**
     * Get available time slots for a specific date
     */
    public function getAvailableTimeSlots(Request $request): JsonResponse
    {
        $request->validate([
            'date' => 'required|date|after:today|before_or_equal:' . now()->addMonth()->format('Y-m-d'),
            'hours' => 'integer|min:2|max:8'
        ]);

        $date = Carbon::parse($request->date);
        $hours = $request->get('hours', 3); // Default to 3 hours
        $dayOfWeek = strtolower($date->format('l'));

        // Available time slots (same as booking wizard)
        $timeSlots = [
            '8:00 AM', '9:00 AM', '10:00 AM', '11:00 AM',
            '12:00 PM', '1:00 PM', '2:00 PM', '3:00 PM',
            '4:00 PM', '5:00 PM'
        ];

        $availability = [];

        foreach ($timeSlots as $timeSlot) {
            $availability[$timeSlot] = $this->isTimeSlotAvailable($date, $timeSlot, $hours, $dayOfWeek);
        }

        return response()->json([
            'success' => true,
            'date' => $date->format('Y-m-d'),
            'availability' => $availability,
            'message' => 'Availability checked successfully'
        ]);
    }

    /**
     * Check if a specific time slot has available cleaners
     */
    private function isTimeSlotAvailable(Carbon $date, string $timeSlot, int $hours, string $dayOfWeek): bool
    {
        try {
            $time = Carbon::parse($timeSlot);
            
            // Get available cleaners for this time slot
            $availableCleaners = User::where('role', 'cleaner')
                ->whereHas('cleanerAvailabilities', function ($query) use ($dayOfWeek, $time, $hours) {
                    $endTime = $time->copy()->addHours($hours);
                    $query->where('day_of_week', $dayOfWeek)
                        ->where('is_available', true)
                        ->whereTime('from_time', '<=', $time->format('H:i:s'))
                        ->whereTime('to_time', '>=', $endTime->format('H:i:s'));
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
                                                  ->whereRaw('time < ?', [$endTime->addHour()->format('H:i:s')])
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

            return $availableCleaners > 0;

        } catch (\Exception $e) {
            \Log::error("Error checking availability for {$timeSlot}: " . $e->getMessage());
            return false;
        }
    }
}