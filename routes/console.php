<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule the expired assignments check to run every minute
Schedule::command('assignments:process-expired')->everyMinute();

// Schedule booking status consistency check every 5 minutes
Schedule::job(new \App\Jobs\SyncBookingStatuses())->everyFiveMinutes();

// Schedule automatic booking status transitions every minute
Schedule::job(new \App\Jobs\UpdateBookingStatuses())->everyMinute();
