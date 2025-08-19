<?php

namespace App\Jobs;

use App\Models\BookingAssignment;
use App\Services\CleanerAssignmentService;
use App\Services\TelegramNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessExpiredAssignments implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Update scheduler heartbeat
        \Illuminate\Support\Facades\Cache::put('last_expired_assignment_check', now(), now()->addMinutes(10));
        
        Log::info('Processing expired booking assignments...');

        // Find all expired assignments that are still pending
        $expiredAssignments = BookingAssignment::where('status', 'pending')
            ->where('token_expires_at', '<', now())
            ->with(['booking', 'cleaner'])
            ->get();

        Log::info("Found {$expiredAssignments->count()} expired assignments to process");

        $assignmentService = new CleanerAssignmentService();
        $telegramService = new TelegramNotificationService();

        foreach ($expiredAssignments as $assignment) {
            try {
                Log::info("Processing expired assignment #{$assignment->id} for booking #{$assignment->booking_id}");

                // Mark the assignment as expired
                $assignment->update([
                    'status' => 'expired',
                    'response_at' => now(),
                    'notes' => 'Assignment expired after 15 minutes'
                ]);

                // Try to reassign to another cleaner (suppress notifications to avoid duplicates)
                $newAssignment = $assignmentService->reassignBooking(
                    $assignment->booking, 
                    $assignment->cleaner,
                    true
                );

                if ($newAssignment) {
                    // Send notification to new cleaner
                    $telegramService->sendAssignmentNotification($newAssignment);
                    Log::info("Successfully reassigned booking #{$assignment->booking_id} to cleaner #{$newAssignment->cleaner_id}");
                } else {
                    // No available cleaners, keep booking in pending_assignment status
                    $assignment->booking->update(['status' => 'pending_assignment']);
                    Log::warning("No available cleaners found for reassignment of booking #{$assignment->booking_id}");
                }

            } catch (\Exception $e) {
                Log::error("Failed to process expired assignment #{$assignment->id}: " . $e->getMessage());
            }
        }

        Log::info('Finished processing expired assignments');
    }
}