<?php

namespace App\Jobs;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdateBookingStatuses implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $now = now();
        $updatedCount = 0;

        // Quick exit: Only check bookings for today and yesterday to limit scope
        $dateRange = [
            $now->subDay()->toDateString(),  // Yesterday (for overnight jobs)
            $now->toDateString(),            // Today
        ];

        // OPTIMIZATION 1: Use bulk updates instead of individual updates
        // Update confirmed bookings to in_progress (bulk update)
        $startedCount = Booking::where('status', 'confirmed')
            ->whereIn('date', $dateRange)
            ->whereRaw('CONCAT(date, " ", time) <= ?', [$now->format('Y-m-d H:i:s')])
            ->update(['status' => 'in_progress']);

        if ($startedCount > 0) {
            Log::info("Bulk updated {$startedCount} bookings from 'confirmed' to 'in_progress'");
            $updatedCount += $startedCount;
        }

        // Individual updates to trigger Observer for commission creation
        $bookingsToComplete = Booking::where('status', 'in_progress')
            ->whereIn('date', $dateRange)
            ->whereRaw('ADDTIME(CONCAT(date, " ", time), SEC_TO_TIME(hours * 3600)) <= ?', [$now->format('Y-m-d H:i:s')])
            ->get();

        $completedCount = 0;
        foreach ($bookingsToComplete as $booking) {
            $booking->update(['status' => 'completed']); // This triggers Observer for commission creation
            $completedCount++;
        }

        if ($completedCount > 0) {
            Log::info("Updated {$completedCount} bookings from 'in_progress' to 'completed' (triggers commission creation)");
            $updatedCount += $completedCount;
        }

        // OPTIMIZATION 3: Only log when there are actual updates
        if ($updatedCount > 0) {
            Log::info("Automatically updated {$updatedCount} booking statuses");
        }
        // No need to log when nothing happens - reduces log noise
    }
}