<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Models\BookingAssignment;
use App\Services\CleanerAssignmentService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncBookingStatuses implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Starting booking status consistency check...');

        $inconsistencies = 0;

        // Check bookings with status 'assigned' but no pending/accepted assignment
        $assignedBookings = Booking::where('status', 'assigned')
            ->whereDoesntHave('assignments', function ($query) {
                $query->whereIn('status', ['pending', 'accepted']);
            })
            ->get();

        foreach ($assignedBookings as $booking) {
            $booking->update(['status' => 'pending_assignment', 'cleaner_id' => null]);
            Log::info("Fixed booking #{$booking->id}: status 'assigned' but no valid assignment");
            $inconsistencies++;
        }

        // Check bookings with accepted assignments but wrong status
        $acceptedAssignments = BookingAssignment::where('status', 'accepted')
            ->whereHas('booking', function ($query) {
                $query->whereNotIn('status', ['confirmed', 'in_progress', 'completed']);
            })
            ->with('booking')
            ->get();

        foreach ($acceptedAssignments as $assignment) {
            $assignment->booking->update(['status' => 'confirmed']);
            Log::info("Fixed booking #{$assignment->booking_id}: had accepted assignment but wrong status");
            $inconsistencies++;
        }

        // Check bookings that reached max attempts but still have 'assigned' status
        $maxAttemptBookings = Booking::where('status', 'assigned')
            ->whereRaw('assignment_attempts >= max_assignment_attempts')
            ->get();

        foreach ($maxAttemptBookings as $booking) {
            $booking->update(['status' => 'pending_assignment', 'cleaner_id' => null]);
            Log::warning("Fixed booking #{$booking->id}: reached max attempts but still marked as assigned");
            $inconsistencies++;
        }

        // Check for orphaned assignments (assignment exists but booking deleted)
        $orphanedAssignments = BookingAssignment::whereDoesntHave('booking')->get();
        foreach ($orphanedAssignments as $assignment) {
            $assignment->delete();
            Log::warning("Deleted orphaned assignment #{$assignment->id}");
            $inconsistencies++;
        }

        // NEW: Check for bookings in pending_assignment status with 0 attempts (orphaned bookings)
        $orphanedBookings = Booking::where('status', 'pending_assignment')
            ->where('assignment_attempts', 0)
            ->where('created_at', '<', now()->subMinutes(5)) // Only if older than 5 minutes
            ->get();

        foreach ($orphanedBookings as $booking) {
            Log::warning("Found orphaned booking #{$booking->id} with 0 assignment attempts");
            
            // Try to assign a cleaner (suppress notifications to avoid duplicates)
            $assignmentService = new CleanerAssignmentService();
            $assignment = $assignmentService->assignCleanerToBooking($booking, true);
            
            if ($assignment) {
                Log::info("Successfully assigned orphaned booking #{$booking->id} to cleaner #{$assignment->cleaner_id}");
            } else {
                Log::warning("Could not assign orphaned booking #{$booking->id} - no cleaners available");
            }
            
            $inconsistencies++;
        }

        if ($inconsistencies > 0) {
            Log::warning("Fixed {$inconsistencies} booking status inconsistencies");
        } else {
            Log::info("No booking status inconsistencies found");
        }

        Log::info('Booking status consistency check completed');
    }
}