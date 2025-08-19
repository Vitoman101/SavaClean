<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class RunSchedulerSafe extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schedule:run-safe';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run Laravel scheduler with error handling and monitoring (CRON-friendly)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $startTime = time();
        
        try {
            $this->info('Running Laravel scheduler...');
            
            // Update heartbeat before running
            Cache::put('scheduler_last_run', now(), now()->addMinutes(10));
            Cache::put('scheduler_status', 'running', now()->addMinutes(10));
            
            // Run the scheduler
            $exitCode = Artisan::call('schedule:run');
            
            // Get scheduler output
            $output = Artisan::output();
            
            if ($exitCode === 0) {
                $duration = time() - $startTime;
                $this->info("Scheduler completed successfully in {$duration}s");
                
                // Log successful runs (but only if tasks actually ran)
                if (strpos($output, 'No scheduled commands are ready to run') === false) {
                    Log::info("Scheduler executed tasks successfully", [
                        'duration' => $duration,
                        'output' => trim($output)
                    ]);
                }
                
                Cache::put('scheduler_status', 'completed', now()->addMinutes(10));
                Cache::put('scheduler_last_success', now(), now()->addDays(7));
                
            } else {
                $this->error("Scheduler failed with exit code: {$exitCode}");
                Log::error("Scheduler execution failed", [
                    'exit_code' => $exitCode,
                    'output' => trim($output)
                ]);
                
                Cache::put('scheduler_status', 'failed', now()->addMinutes(10));
                return $exitCode;
            }
            
            // Output scheduler results for debugging
            if ($this->option('verbose')) {
                $this->line("Scheduler output:");
                $this->line($output);
            }
            
            return 0;
            
        } catch (\Exception $e) {
            $duration = time() - $startTime;
            $this->error("Scheduler error after {$duration}s: " . $e->getMessage());
            
            Log::error("Scheduler execution error", [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'duration' => $duration
            ]);
            
            Cache::put('scheduler_status', 'error', now()->addMinutes(10));
            return 1;
        }
    }
}
