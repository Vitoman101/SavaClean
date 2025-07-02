<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanerAssignmentService
{
    /** @var int Buffer time in hours between jobs */
    private const BUFFER_TIME_HOURS = 1;

    /**
     * Assign a cleaner to a booking using round-robin algorithm
     */
    public function assignCleanerToBooking(Booking $booking): ?BookingAssignment
    {
        try {
            // Check if max attempts reached
            if ($booking->hasReachedMaxAttempts()) {
                Log::warning("Booking #{$booking->id} has reached max assignment attempts ({$booking->assignment_attempts}/{$booking->max_assignment_attempts})");
                $booking->update(['status' => 'pending_assignment']);
                $this->notifyAdminsOfUnassignedBooking($booking, 'Maximum assignment attempts reached');
                return null;
            }

            // Get available cleaners for the booking date and time
            $availableCleaners = $this->getAvailableCleaners($booking);
            
            if ($availableCleaners->isEmpty()) {
                Log::warning("No available cleaners found for booking #{$booking->id}");
                $booking->update(['status' => 'pending_assignment']);
                
                // Determine the reason
                $totalCleaners = User::where('role', 'cleaner')->count();
                if ($totalCleaners == 0) {
                    $reason = 'No cleaners registered in the system';
                } elseif ($booking->rejected_cleaner_ids && count($booking->rejected_cleaner_ids) >= $totalCleaners) {
                    $reason = 'All available cleaners have rejected this booking';
                } else {
                    $reason = 'No cleaners available for the requested time slot';
                }
                
                $this->notifyAdminsOfUnassignedBooking($booking, $reason);
                return null;
            }

            // Select cleaner using round-robin
            $selectedCleaner = $this->selectCleanerRoundRobin($availableCleaners);
            
            // Create assignment
            $assignment = DB::transaction(function () use ($booking, $selectedCleaner) {
                // Increment assignment attempts
                $booking->incrementAssignmentAttempts();

                // Create the assignment
                $assignment = BookingAssignment::create([
                    'booking_id' => $booking->id,
                    'cleaner_id' => $selectedCleaner->id,
                    'status' => 'pending',
                    'assigned_at' => now(),
                ]);

                // Update booking status
                $booking->update([
                    'status' => 'assigned',
                    'cleaner_id' => $selectedCleaner->id,
                ]);

                // Update cleaner's last assigned timestamp
                $selectedCleaner->update(['last_assigned_at' => now()]);

                return $assignment;
            });

            Log::info("Cleaner #{$selectedCleaner->id} assigned to booking #{$booking->id} (attempt {$booking->assignment_attempts})");
            
            // Send Telegram notification
            try {
                $telegramService = new TelegramNotificationService();
                $telegramService->sendAssignmentNotification($assignment);
                Log::info("Telegram notification sent successfully");
            } catch (\Exception $e) {
                Log::error("Failed to send Telegram notification: " . $e->getMessage());
                // Continue anyway - assignment should still work
            }
            
            return $assignment;

        } catch (\Exception $e) {
            Log::error("Error assigning cleaner to booking #{$booking->id}: " . $e->getMessage());
            $booking->update(['status' => 'pending_assignment']);
            return null;
        }
    }

    /**
     * Get available cleaners for a specific booking
     */
    private function getAvailableCleaners(Booking $booking): Collection
    {
        $bookingDate = $booking->date instanceof Carbon ? $booking->date : Carbon::parse($booking->date);
        $bookingTime = Carbon::parse($booking->time);
        $dayOfWeek = strtolower($bookingDate->format('l')); // monday, tuesday, etc.

        $cleaners = User::where('role', 'cleaner')
            ->whereHas('cleanerAvailabilities', function ($query) use ($dayOfWeek, $bookingTime, $booking) {
                $bookingEndTime = $bookingTime->copy()->addHours($booking->hours ?? 2);
                $query->where('day_of_week', $dayOfWeek)
                    ->where('is_available', true)
                    ->whereTime('from_time', '<=', $bookingTime->format('H:i:s'))
                    ->whereTime('to_time', '>=', $bookingEndTime->format('H:i:s'));
            })
            // Exclude cleaners who already have bookings at this time (with 1-hour buffer)
            ->whereDoesntHave('assignedBookings', function ($query) use ($bookingDate, $bookingTime, $booking) {
                $bookingEndTime = $bookingTime->copy()->addHours($booking->hours ?? 2);
                
                $query->where('date', $bookingDate->format('Y-m-d'))
                    ->where('status', '!=', 'cancelled')
                    ->where('status', '!=', 'completed')
                    ->where(function ($q) use ($bookingTime, $bookingEndTime) {
                        // Check for overlapping bookings with 1-hour buffer
                        // New booking should not start within 1 hour after existing booking ends
                        // New booking should not end within 1 hour before existing booking starts
                        
                        $q->where(function ($q1) use ($bookingTime, $bookingEndTime) {
                            // Check for time conflicts with 1-hour buffer
                            $this->addBufferTimeConflictCheck($q1, $bookingTime, $bookingEndTime);
                        });
                    });
            })
            ->orderBy('last_assigned_at', 'asc') // Prioritize cleaners who haven't been assigned recently
            ->get();

        // Filter out cleaners who have already rejected this booking
        return $cleaners->filter(function ($cleaner) use ($booking) {
            return !$booking->hasCleanerRejected($cleaner->id);
        });
    }

    /**
     * Select a cleaner using round-robin algorithm
     */
    private function selectCleanerRoundRobin(Collection $cleaners): User
    {
        // The cleaners are already ordered by last_assigned_at (oldest first)
        // So the first cleaner is the one who hasn't been assigned for the longest time
        return $cleaners->first();
    }

    /**
     * Reassign booking if cleaner rejects
     */
    public function reassignBooking(Booking $booking, User $excludeCleaner): ?BookingAssignment
    {
        // Get available cleaners excluding the one who rejected
        $availableCleaners = $this->getAvailableCleaners($booking)
            ->reject(function ($cleaner) use ($excludeCleaner) {
                return $cleaner->id === $excludeCleaner->id;
            });

        if ($availableCleaners->isEmpty()) {
            Log::warning("No other available cleaners found for booking #{$booking->id}");
            $booking->update(['status' => 'pending_assignment']);
            
            // Notify admins about the unassigned booking
            $totalCleaners = User::where('role', 'cleaner')->count();
            $rejectedCount = is_array($booking->rejected_cleaner_ids) ? count($booking->rejected_cleaner_ids) : 0;
            
            if ($rejectedCount >= $totalCleaners) {
                $reason = "All {$totalCleaners} cleaners have rejected this booking";
            } else {
                $reason = "No other cleaners available after rejection (rejected by {$rejectedCount} cleaners)";
            }
            
            $this->notifyAdminsOfUnassignedBooking($booking, $reason);
            return null;
        }

        // Select next cleaner
        $selectedCleaner = $this->selectCleanerRoundRobin($availableCleaners);
        
        // Create new assignment
        return DB::transaction(function () use ($booking, $selectedCleaner) {
            $assignment = BookingAssignment::create([
                'booking_id' => $booking->id,
                'cleaner_id' => $selectedCleaner->id,
                'status' => 'pending',
                'assigned_at' => now(),
            ]);

            $booking->update([
                'status' => 'assigned',
                'cleaner_id' => $selectedCleaner->id,
            ]);

            $selectedCleaner->update(['last_assigned_at' => now()]);

            return $assignment;
        });
    }

    /**
     * Add buffer time conflict checking to query
     * 
     * Buffer Logic:
     * - If existing job ends at 2 PM, cleaner can't start new job until 3 PM
     * - If new job ends at 4 PM, cleaner can't have existing job starting until 5 PM
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param Carbon $newBookingStart
     * @param Carbon $newBookingEnd
     */
    private function addBufferTimeConflictCheck($query, Carbon $newBookingStart, Carbon $newBookingEnd): void
    {
        $bufferHours = self::BUFFER_TIME_HOURS;
        
        $query->where(function ($q) use ($newBookingStart, $newBookingEnd, $bufferHours) {
            // Case 1: Existing booking ends + buffer time conflicts with new booking start
            // If existing job ends at 2 PM (+ 1 hour buffer = 3 PM), new job can't start before 3 PM
            $q->whereRaw(
                'ADDTIME(time, SEC_TO_TIME((hours + ?) * 3600)) > ?', 
                [$bufferHours, $newBookingStart->format('H:i:s')]
            )
            // Case 2: New booking end + buffer time conflicts with existing booking start  
            // If new job ends at 4 PM (+ 1 hour buffer = 5 PM), existing job can't start before 5 PM
            ->whereRaw(
                'time < ?', 
                [$newBookingEnd->addHours($bufferHours)->format('H:i:s')]
            );
        });
    }

    /**
     * Notify all admins about unassigned booking via Telegram
     */
    private function notifyAdminsOfUnassignedBooking(Booking $booking, string $reason): void
    {
        try {
            $admins = User::where('role', 'admin')
                ->whereNotNull('telegram_phone')
                ->get();
            
            if ($admins->isEmpty()) {
                Log::error("No admins with Telegram found to notify about unassigned booking #{$booking->id}");
                return;
            }

            $telegramService = new TelegramNotificationService();
            
            foreach ($admins as $admin) {
                $message = $this->buildAdminNotificationMessage($booking, $reason);
                $telegramService->sendTelegramMessage($admin->telegram_phone, $message);
            }
            
            Log::info("Notified {$admins->count()} admin(s) via Telegram about unassigned booking #{$booking->id}");
            
        } catch (\Exception $e) {
            Log::error("Failed to notify admins about unassigned booking: " . $e->getMessage());
        }
    }

    /**
     * Build admin notification message for Telegram
     */
    private function buildAdminNotificationMessage(Booking $booking, string $reason): string
    {
        return "🚨 *URGENT: Unassigned Booking!*\n\n" .
               "⚠️ *Reason:* {$reason}\n\n" .
               "📋 *Booking Details:*\n" .
               "• ID: #{$booking->id}\n" .
               "• Customer: {$booking->name}\n" .
               "• Phone: {$booking->phone}\n" .
               "• Date: {$booking->date->format('M j, Y')}\n" .
               "• Time: {$booking->time}\n" .
               "• Service: {$booking->service_type_name}\n" .
               "• Attempts: {$booking->assignment_attempts}/{$booking->max_assignment_attempts}\n\n" .
               "🔗 [View in Admin Panel](" . url('/admin/bookings/' . $booking->id . '/edit') . ")\n\n" .
               "⚡ *Action Required:* Please manually assign a cleaner or contact the customer immediately!";
    }
}