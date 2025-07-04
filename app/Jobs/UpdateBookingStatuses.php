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
        Log::info('Starting automatic booking status updates...');

        $now = now();
        $updatedCount = 0;

        // Update confirmed bookings to in_progress when their start time has arrived
        $bookingsToStart = Booking::where('status', 'confirmed')
            ->where('date', '<=', $now->toDateString())
            ->whereRaw('CONCAT(date, " ", time) <= ?', [$now->format('Y-m-d H:i:s')])
            ->get();

        foreach ($bookingsToStart as $booking) {
            $booking->update(['status' => 'in_progress']);
            Log::info("Updated booking #{$booking->id} from 'confirmed' to 'in_progress'");
            $updatedCount++;
        }

        // Update in_progress bookings to completed when their end time has passed
        $bookingsToComplete = Booking::where('status', 'in_progress')
            ->where('date', '<=', $now->toDateString())
            ->whereRaw('ADDTIME(CONCAT(date, " ", time), SEC_TO_TIME(hours * 3600)) <= ?', [$now->format('Y-m-d H:i:s')])
            ->get();

        foreach ($bookingsToComplete as $booking) {
            $booking->update(['status' => 'completed']);
            Log::info("Updated booking #{$booking->id} from 'in_progress' to 'completed'");
            $updatedCount++;
        }

        if ($updatedCount > 0) {
            Log::info("Automatically updated {$updatedCount} booking statuses");
        } else {
            Log::info("No booking status updates needed");
        }

        Log::info('Automatic booking status updates completed');
    }
}