<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SystemQueueMonitor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:queue-monitor {--restart : Restart queue workers after monitoring}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Monitor system background queue workers and handle stalled jobs';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info("Checking system background queues...");

        try {
            // Check failed jobs table if exists
            if (DB::getSchemaBuilder()->hasTable('failed_jobs')) {
                $failedCount = DB::table('failed_jobs')->count();
                $this->info("Current Failed Jobs Count: {$failedCount}");

                if ($failedCount > 100) {
                    $this->warn("High number of failed jobs detected ({$failedCount}). Logging warning...");
                    Log::warning("SystemQueueMonitor: High failed jobs count ({$failedCount}) detected.");
                }
            }
        } catch (\Exception $e) {
            $this->error("Could not check failed jobs table: " . $e->getMessage());
        }

        if ($this->option('restart')) {
            $this->info("Signaling queue workers to restart cleanly...");
            Artisan::call('queue:restart');
            $this->info("Queue restart command broadcasted successfully.");
        }

        $this->info("System queue check completed.");
        return 0;
    }
}
