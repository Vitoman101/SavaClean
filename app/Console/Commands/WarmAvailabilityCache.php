<?php

namespace App\Console\Commands;

use App\Services\AvailabilityCacheService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class WarmAvailabilityCache extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'cache:warm-availability {--days=7 : Number of days to warm cache for}';

    /**
     * The console command description.
     */
    protected $description = 'Warm the availability cache for upcoming dates';

    /**
     * Execute the console command.
     */
    public function handle(AvailabilityCacheService $cacheService): int
    {
        $days = (int) $this->option('days');
        
        $this->info("Warming availability cache for the next {$days} days...");
        
        $progressBar = $this->output->createProgressBar($days * 3); // 3 different hour options
        
        for ($i = 1; $i <= $days; $i++) {
            $date = Carbon::now()->addDays($i)->format('Y-m-d');
            
            // Warm cache for common booking durations
            foreach ([2, 3, 4] as $hours) {
                $cacheService->getTimeSlotAvailability($date, $hours);
                $progressBar->advance();
            }
        }
        
        $progressBar->finish();
        $this->newLine();
        
        // Also warm static caches
        $this->info('Warming static caches...');
        $cacheService->getCachedCities();
        $cacheService->getCachedServiceTypes();
        
        $this->info('✅ Cache warming completed successfully!');
        
        return Command::SUCCESS;
    }
}