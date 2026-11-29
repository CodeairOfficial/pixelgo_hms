<?php

namespace App\Console\Commands;

use App\Models\BusinessOutlet;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CatalogBackfillCommand extends Command
{
    protected $signature = 'catalog:backfill
                            {--execute : Persist changes (defaults to dry-run)}
                            {--json : Output summary as JSON}';

    protected $aliases = ['catalog:sync-outlets'];

    protected $description = 'Backfill missing outlet_id on catalog and booking tables safely (dry-run by default).';

    private const TARGET_TABLES = [
        'bookings'          => 'hotel',
        'rooms'             => 'hotel',
        'room_types'        => 'hotel',
        'resort_bookings'   => 'resort',
        'resort_packages'   => 'resort',
        'restaurant_orders' => 'restaurant',
        'bar_orders'        => 'bar',
        'event_bookings'    => 'banquet',
    ];

    public function handle(): int
    {
        $execute = (bool) $this->option('execute');
        $summary = [
            'mode'      => $execute ? 'execute' : 'dry-run',
            'updated'   => 0,
            'skipped_ambiguous' => 0,
            'tables'    => [],
        ];

        $run = function () use ($execute, &$summary) {
            foreach (self::TARGET_TABLES as $table => $module) {
                if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'outlet_id')) {
                    continue;
                }

                $ownerCol = Schema::hasColumn($table, 'owner_id') ? 'owner_id' : (Schema::hasColumn($table, 'vendor_id') ? 'vendor_id' : null);
                if (!$ownerCol) {
                    continue;
                }

                $tableStats = ['updated' => 0, 'skipped_ambiguous' => 0];
                $rows = DB::table($table)->whereNull('outlet_id')->select('id', $ownerCol)->get();

                foreach ($rows as $row) {
                    $ownerId = (int) $row->{$ownerCol};
                    if ($ownerId <= 0) {
                        $tableStats['skipped_ambiguous']++;
                        continue;
                    }

                    $outlets = BusinessOutlet::where('owner_id', $ownerId)
                        ->where('module', $module)
                        ->where('is_active', 1)
                        ->pluck('id');

                    // Skip ambiguous mappings (0 or >1 active outlets for that module)
                    if ($outlets->count() !== 1) {
                        $tableStats['skipped_ambiguous']++;
                        continue;
                    }

                    if ($execute) {
                        DB::table($table)
                            ->where('id', $row->id)
                            ->whereNull('outlet_id')
                            ->update(['outlet_id' => $outlets->first()]);
                    }
                    $tableStats['updated']++;
                }

                $summary['updated'] += $tableStats['updated'];
                $summary['skipped_ambiguous'] += $tableStats['skipped_ambiguous'];
                $summary['tables'][$table] = $tableStats;
            }
        };

        if ($execute) {
            DB::transaction($run);
        } else {
            $run();
        }

        if ($this->option('json')) {
            $this->line(json_encode($summary, JSON_PRETTY_PRINT));
        } else {
            $this->info("Catalog backfill ({$summary['mode']}): updated={$summary['updated']}, skipped_ambiguous={$summary['skipped_ambiguous']}");
        }

        return self::SUCCESS;
    }
}
