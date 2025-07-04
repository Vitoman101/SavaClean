<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// OPTIMIZED SCHEDULER: Reduced frequency to prevent overload

// Process expired assignments every 5 minutes (was every minute)
// Most assignments are 15+ minute windows, so 5 minutes is sufficient
Schedule::command('assignments:process-expired')->everyFiveMinutes();

// Booking status consistency check every 15 minutes (was 5 minutes)
// This is a safety net, doesn't need to run frequently
Schedule::job(new \App\Jobs\SyncBookingStatuses())->everyFifteenMinutes();

// Automatic status transitions every 5 minutes (was every minute)
// Status changes are not time-critical to the minute
Schedule::job(new \App\Jobs\UpdateBookingStatuses())->everyFiveMinutes();
