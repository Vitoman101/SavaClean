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
    public function assignCleanerToBooking(Booking $booking, bool $suppressNotifications = false): ?BookingAssignment
    {
        try {
            // Check if max attempts reached
            if ($booking->hasReachedMaxAttempts()) {
                Log::warning("Booking #{$booking->id} has reached max assignment attempts ({$booking->assignment_attempts}/{$booking->max_assignment_attempts})");
                $booking->update(['status' => 'pending_assignment']);
                if (!$suppressNotifications) {
                    $this->notifyAdminsOfUnassignedBooking($booking, 'Maximum assignment attempts reached');
                }
                return null;
            }

            // Get available cleaners for the booking date and time
            $availableCleaners = $this->getAvailableCleaners($booking);
            
            if ($availableCleaners->isEmpty()) {
                Log::warning("No available cleaners found for booking #{$booking->id} in city #{$booking->city_id}");
                $booking->update(['status' => 'pending_assignment']);
                
                // Determine the reason with city context
                $totalCleaners = User::where('role', 'cleaner')->count();
                $cityCleaners = User::where('role', 'cleaner')
                    ->where('city_id', $booking->city_id)
                    ->whereNotNull('city_id')
                    ->count();
                    
                if ($totalCleaners == 0) {
                    $reason = 'No cleaners registered in the system';
                } elseif ($cityCleaners == 0) {
                    $cityName = $booking->city->name ?? 'Unknown';
                    $reason = "No cleaners available in {$cityName} - consider expanding cleaner coverage to this city";
                } elseif ($booking->rejected_cleaner_ids && count($booking->rejected_cleaner_ids) >= $cityCleaners) {
                    $reason = 'All cleaners in this city have rejected this booking';
                } else {
                    $cityName = $booking->city->name ?? 'Unknown';
                    $reason = "No cleaners available in {$cityName} for the requested time slot";
                }
                
                if (!$suppressNotifications) {
                    $this->notifyAdminsOfUnassignedBooking($booking, $reason);
                }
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
                $success = $telegramService->sendAssignmentNotification($assignment);
                if ($success) {
                    Log::info("Telegram notification sent successfully");
                } else {
                    Log::warning("Telegram notification failed to send (check previous error logs)");
                }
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
            // CITY-BASED FILTERING: Only match cleaners in the same city as the booking
            ->where('city_id', $booking->city_id)
            ->whereNotNull('city_id') // Ensure cleaner has a city assigned
            ->whereHas('cleanerAvailabilities', function ($query) use ($dayOfWeek, $bookingTime, $booking) {
                $bookingEndTime = $bookingTime->copy()->addHours($booking->hours ?? 2);
                $query->where('day_of_week', $dayOfWeek)
                    ->where('is_available', true)
                    ->whereTime('from_time', '<=', $bookingTime->format('H:i:s'));
                    
                // Handle jobs that don't span midnight (end time is after start time)
                if ($bookingEndTime->format('H:i:s') >= $bookingTime->format('H:i:s')) {
                    $query->whereTime('to_time', '>=', $bookingEndTime->format('H:i:s'));
                } else {
                    // Job spans midnight - cleaner must work until at least midnight (23:59:59)
                    $query->whereTime('to_time', '>=', '23:59:59');
                }
            })
            // Exclude cleaners who already have bookings at this time (with smart 1-hour buffer)
            ->whereDoesntHave('assignedBookings', function ($query) use ($bookingDate, $bookingTime, $booking, $dayOfWeek) {
                $bookingEndTime = $bookingTime->copy()->addHours($booking->hours ?? 2);
                
                $query->where('date', $bookingDate->format('Y-m-d'))
                    ->where('status', '!=', 'cancelled')
                    ->where('status', '!=', 'completed')
                    ->where(function ($q) use ($bookingTime, $bookingEndTime, $dayOfWeek) {
                        // Smart buffer logic: only apply buffer if existing job doesn't end at availability cutoff
                        $q->where(function ($subQuery) use ($bookingTime, $bookingEndTime, $dayOfWeek) {
                            // Case 1: Direct time overlap (no buffer needed)
                            $subQuery->where(function ($directOverlap) use ($bookingTime, $bookingEndTime) {
                                $directOverlap->whereRaw('time < ?', [$bookingEndTime->format('H:i:s')])
                                           ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) > ?', [$bookingTime->format('H:i:s')]);
                            })
                            // Case 2: Buffer conflicts, but only if existing job doesn't end at availability cutoff
                            ->orWhere(function ($bufferConflict) use ($bookingTime, $bookingEndTime, $dayOfWeek) {
                                $bufferConflict->whereRaw('ADDTIME(time, SEC_TO_TIME((hours + 1) * 3600)) > ?', [$bookingTime->format('H:i:s')])
                                              ->whereRaw('time <= ?', [$bookingEndTime->format('H:i:s')])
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
            ->orderBy('last_assigned_at', 'asc') // Prioritize cleaners who haven't been assigned recently
            ->get();

        // Filter out cleaners who have already rejected this booking
        $filteredCleaners = $cleaners->filter(function ($cleaner) use ($booking) {
            return !$booking->hasCleanerRejected($cleaner->id);
        });

        // Apply soft locking: exclude cleaners with pending assignments for this time slot
        return $filteredCleaners->filter(function ($cleaner) use ($booking, $bookingDate, $bookingTime) {
            return !$this->hasConflictingPendingAssignment($cleaner->id, $bookingDate, $bookingTime, $booking->hours ?? 2);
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
    public function reassignBooking(Booking $booking, User $excludeCleaner, bool $suppressNotifications = false): ?BookingAssignment
    {
        // Check if max attempts reached
        if ($booking->hasReachedMaxAttempts()) {
            Log::warning("Booking #{$booking->id} has reached max assignment attempts ({$booking->assignment_attempts}/{$booking->max_assignment_attempts})");
            $booking->update(['status' => 'pending_assignment']);
            if (!$suppressNotifications) {
                $this->notifyAdminsOfUnassignedBooking($booking, 'Maximum assignment attempts reached after multiple cleaners did not respond');
            }
            return null;
        }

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
            
            if (!$suppressNotifications) {
                $this->notifyAdminsOfUnassignedBooking($booking, $reason);
            }
            return null;
        }

        // Select next cleaner
        $selectedCleaner = $this->selectCleanerRoundRobin($availableCleaners);
        
        // Create new assignment
        return DB::transaction(function () use ($booking, $selectedCleaner) {
            // Increment assignment attempts
            $booking->incrementAssignmentAttempts();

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
        $bookingDate = $booking->date instanceof Carbon ? $booking->date : Carbon::parse((string) $booking->date);
        
        $cityName = $booking->city->name ?? 'Unknown City';
        
        return "🚨 *URGENT: Unassigned Booking!*\n\n" .
               "⚠️ *Reason:* {$reason}\n\n" .
               "📋 *Booking Details:*\n" .
               "• ID: #{$booking->id}\n" .
               "• Customer: {$booking->name}\n" .
               "• Phone: {$booking->phone}\n" .
               "• City: {$cityName}\n" .
               "• Date: {$bookingDate->format('M j, Y')}\n" .
               "• Time: {$booking->time}\n" .
               "• Service: {$booking->service_type_name}\n" .
               "• Attempts: {$booking->assignment_attempts}/{$booking->max_assignment_attempts}\n\n" .
               "🔗 [View in Admin Panel](" . url("/admin/bookings/{$booking->id}/edit") . ")\n\n" .
               "⚡ *Action Required:* Please manually assign a cleaner or contact the customer immediately!";
    }

    /**
     * Check if cleaner has conflicting pending assignments for the given time slot
     */
    private function hasConflictingPendingAssignment(int $cleanerId, Carbon $bookingDate, Carbon $bookingTime, int $hours): bool
    {
        $bookingEndTime = $bookingTime->copy()->addHours($hours);
        
        return BookingAssignment::where('cleaner_id', $cleanerId)
            ->where('status', 'pending')
            ->whereHas('booking', function ($query) use ($bookingDate, $bookingTime, $bookingEndTime) {
                $query->where('date', $bookingDate->format('Y-m-d'))
                    ->where('status', '!=', 'cancelled')
                    ->where('status', '!=', 'completed')
                    ->where(function ($timeQuery) use ($bookingTime, $bookingEndTime) {
                        // Direct overlap check
                        $timeQuery->where(function ($directOverlap) use ($bookingTime, $bookingEndTime) {
                            $directOverlap->whereRaw('time < ?', [$bookingEndTime->format('H:i:s')])
                                         ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) > ?', [$bookingTime->format('H:i:s')]);
                        })
                        // Buffer overlap check
                        ->orWhere(function ($bufferOverlap) use ($bookingTime, $bookingEndTime) {
                            $bufferOverlap->whereRaw('ADDTIME(time, SEC_TO_TIME((hours + 1) * 3600)) > ?', [$bookingTime->format('H:i:s')])
                                         ->whereRaw('time <= ?', [$bookingEndTime->format('H:i:s')]);
                        });
                    });
            })
            ->exists();
    }
}