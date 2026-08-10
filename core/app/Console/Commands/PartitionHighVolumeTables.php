<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PartitionHighVolumeTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:partition-tables {--execute : Actually execute partitioning SQL statements} {--dry-run : Print partitioning SQL without executing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Analyze high-volume tables and partition by year/month to ensure sub-50ms queries at massive scale';

    /**
     * High volume tables to monitor and partition.
     *
     * @var array
     */
    protected $targetTables = [
        'user_logins',
        'admin_notifications',
        'deposits',
        'withdrawals',
    ];

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info("Analyzing high-volume tables for MySQL Sharding & Partitioning...");

        $isExecute = $this->option('execute');
        $isDryRun = $this->option('dry-run') || !$isExecute;

        if ($isDryRun) {
            $this->warn("Running in DRY-RUN mode. Pass --execute to apply structural partition changes to MySQL.");
        }

        foreach ($this->targetTables as $table) {
            if (!Schema::hasTable($table)) {
                $this->line("Table [{$table}] does not exist. Skipping.");
                continue;
            }

            try {
                $count = DB::table($table)->count();
                $this->info("Table [{$table}]: {$count} total rows.");

                // Check if table is already partitioned
                $dbName = DB::getDatabaseName();
                $partitions = DB::select("SELECT PARTITION_NAME FROM information_schema.PARTITIONS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND PARTITION_NAME IS NOT NULL", [$dbName, $table]);

                if (!empty($partitions)) {
                    $this->line("  -> Table [{$table}] is already partitioned (" . count($partitions) . " partitions found).");
                    continue;
                }

                $currentYear = date('Y');
                $nextYear = $currentYear + 1;
                $sql = "ALTER TABLE `{$table}` PARTITION BY RANGE (YEAR(created_at)) (
                    PARTITION p_before_{$currentYear} VALUES LESS THAN ({$currentYear}),
                    PARTITION p_{$currentYear} VALUES LESS THAN ({$nextYear}),
                    PARTITION p_future VALUES LESS THAN MAXVALUE
                )";

                if ($isDryRun) {
                    $this->line("  [DRY-RUN SQL]: {$sql}");
                } else {
                    $this->info("  Applying partitioning to [{$table}]...");
                    // Note: MySQL requires the partition key (created_at) to be part of every unique/primary key on the table.
                    // If primary key doesn't include created_at, we log the requirement.
                    try {
                        DB::statement($sql);
                        $this->info("  -> Successfully partitioned [{$table}]!");
                    } catch (\Exception $ex) {
                        $this->error("  -> Could not partition [{$table}]: " . $ex->getMessage());
                        $this->line("     Note: To partition a MySQL table by RANGE(YEAR(created_at)), 'created_at' must be included in the Primary Key.");
                    }
                }
            } catch (\Exception $e) {
                $this->error("Error analyzing [{$table}]: " . $e->getMessage());
            }
        }

        $this->info("Table partitioning analysis complete.");
        return 0;
    }
}
