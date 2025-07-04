<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CacheStatus extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'cache:status';

    /**
     * The console command description.
     */
    protected $description = 'Display Redis cache status and key statistics';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🔍 Redis Cache Status');
        $this->newLine();

        // Get Redis connection info
        try {
            $redis = Cache::getRedis();
            $info = $redis->info();
            
            $this->table(
                ['Metric', 'Value'],
                [
                    ['Redis Version', $info['redis_version'] ?? 'N/A'],
                    ['Connected Clients', $info['connected_clients'] ?? 'N/A'],
                    ['Used Memory', $this->formatBytes($info['used_memory'] ?? 0)],
                    ['Total Commands Processed', number_format($info['total_commands_processed'] ?? 0)],
                    ['Keyspace Hits', number_format($info['keyspace_hits'] ?? 0)],
                    ['Keyspace Misses', number_format($info['keyspace_misses'] ?? 0)],
                    ['Hit Rate', $this->calculateHitRate($info)],
                ]
            );

            $this->newLine();
            $this->info('📊 SavaClean Cache Keys');
            
            // Get our application cache keys (with Laravel prefix)
            $prefix = config('cache.prefix') ?: '';
            $patterns = [
                '*cleaner_availability_*' => 'Cleaner Availability',
                '*time_slot_availability_*' => 'Time Slot Availability', 
                '*available_cleaners_*' => 'Available Cleaners',
                '*cities_active' => 'Active Cities',
                '*service_types' => 'Service Types',
            ];

            $totalKeys = 0;
            $tableData = [];

            foreach ($patterns as $pattern => $description) {
                $keys = $redis->keys($pattern);
                $count = count($keys);
                $totalKeys += $count;
                
                // Get TTL info for first key if exists
                $ttl = $count > 0 ? $redis->ttl($keys[0]) : 'N/A';
                $ttlFormatted = is_numeric($ttl) ? ($ttl > 0 ? gmdate('H:i:s', $ttl) : 'No expiry') : 'N/A';
                
                $tableData[] = [$description, $count, $ttlFormatted];
            }

            $this->table(
                ['Cache Type', 'Key Count', 'TTL (first key)'],
                $tableData
            );

            $this->newLine();
            $this->info("📈 Total Application Cache Keys: {$totalKeys}");
            
            // Performance test
            $this->newLine();
            $this->info('⚡ Performance Test');
            
            $start = microtime(true);
            Cache::get('test_performance_key');
            $end = microtime(true);
            $latency = round(($end - $start) * 1000, 2);
            
            $this->line("Cache GET latency: {$latency}ms");
            
            if ($latency < 1) {
                $this->line('<fg=green>✅ Excellent performance!</>');
            } elseif ($latency < 5) {
                $this->line('<fg=yellow>⚠️  Good performance</>');
            } else {
                $this->line('<fg=red>❌ Slow performance - check Redis connection</>');
            }

        } catch (\Exception $e) {
            $this->error('❌ Failed to connect to Redis: ' . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $factor = floor((strlen($bytes) - 1) / 3);
        return sprintf("%.2f", $bytes / pow(1024, $factor)) . ' ' . @$units[$factor];
    }

    private function calculateHitRate(array $info): string
    {
        $hits = $info['keyspace_hits'] ?? 0;
        $misses = $info['keyspace_misses'] ?? 0;
        $total = $hits + $misses;
        
        if ($total === 0) {
            return 'N/A';
        }
        
        $rate = ($hits / $total) * 100;
        return sprintf('%.2f%%', $rate);
    }
}