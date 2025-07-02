<?php

namespace App\Console\Commands;

use App\Jobs\ProcessExpiredAssignments;
use Illuminate\Console\Command;

class ScheduleExpiredAssignments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assignments:process-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process expired booking assignments and reassign to next available cleaner';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Dispatching job to process expired assignments...');
        
        ProcessExpiredAssignments::dispatch();
        
        $this->info('Job dispatched successfully!');
        
        return 0;
    }
}