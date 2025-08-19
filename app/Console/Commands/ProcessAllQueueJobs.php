<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class ProcessAllQueueJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:process-all {--timeout=300 : Maximum execution time in seconds}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process all queued jobs until queue is empty (CRON-friendly)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $timeout = (int) $this->option('timeout');
        $startTime = time();
        $processedJobs = 0;
        
        $this->info("Starting queue processing (timeout: {$timeout}s)...");
        
        try {
            // Process jobs until queue is empty or timeout reached
            while (true) {
                // Check timeout
                if (time() - $startTime >= $timeout) {
                    $this->warn("Timeout reached ({$timeout}s). Stopping gracefully.");
                    break;
                }
                
                // Check if there are any jobs in the database queue
                $jobCount = DB::table('jobs')->count();
                
                if ($jobCount === 0) {
                    $this->info("Queue is empty. Processed {$processedJobs} jobs total.");
                    break;
                }
                
                $this->line("Found {$jobCount} jobs in queue...");
                
                // Process jobs from both queues with stop-when-empty flag
                $exitCode = Artisan::call('queue:work', [
                    '--queue' => 'default,emails',
                    '--stop-when-empty' => true,
                    '--timeout' => min(60, $timeout - (time() - $startTime)), // Dynamic timeout
                    '--memory' => 128,
                    '--tries' => 3,
                ]);
                
                if ($exitCode !== 0) {
                    $this->error("Queue worker exited with error code: {$exitCode}");
                    break;
                }
                
                // Count how many jobs we processed in this batch
                $remainingJobs = DB::table('jobs')->count();
                $batchProcessed = $jobCount - $remainingJobs;
                $processedJobs += $batchProcessed;
                
                if ($batchProcessed > 0) {
                    $this->info("Processed {$batchProcessed} jobs in this batch.");
                } else {
                    // No jobs processed, might be stuck
                    $this->warn("No jobs processed in this batch. Stopping to prevent infinite loop.");
                    break;
                }
                
                // Brief pause to prevent overwhelming the system
                usleep(100000); // 0.1 second
            }
            
            // Check for failed jobs and report
            $failedJobs = DB::table('failed_jobs')->count();
            if ($failedJobs > 0) {
                $this->warn("There are {$failedJobs} failed jobs in the queue.");
            }
            
            $duration = time() - $startTime;
            $this->info("Queue processing completed in {$duration}s. Total jobs processed: {$processedJobs}");
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("Error processing queue: " . $e->getMessage());
            return 1;
        }
    }
}
