<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Restaurant POS was crashing under concurrent load with
 * "Duplicate entry '0' for key 'PRIMARY'" because the underlying tables
 * had lost their AUTO_INCREMENT attribute somewhere along the migration
 * chain (likely a doctrine/dbal modify that dropped it). The controller
 * compensated by computing max(id)+1 on the fly — but that's racy.
 *
 * This migration restores AUTO_INCREMENT defensively on both tables and
 * seeds the counter past the current max so the racy fallback in
 * Restaurant/PosController is no longer triggered.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['restaurant_orders', 'restaurant_order_items'] as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            // Promote any id=0 ghost rows so the unique key isn't squatted.
            $zeros = DB::table($table)->where('id', 0)->get();
            if ($zeros->isNotEmpty()) {
                $max = (int) (DB::table($table)->max('id') ?? 0);
                foreach ($zeros as $row) {
                    $max++;
                    DB::table($table)
                        ->where('id', 0)
                        ->limit(1)
                        ->update(['id' => $max]);
                }
            }

            // Force AUTO_INCREMENT and bump the counter past max so
            // future inserts can't collide on id=0.
            try {
                DB::statement("ALTER TABLE `$table` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
            } catch (\Throwable $e) {
                // Non-MySQL drivers won't accept this — ignore; tests run on sqlite.
            }

            $max = (int) (DB::table($table)->max('id') ?? 0);
            try {
                DB::statement("ALTER TABLE `$table` AUTO_INCREMENT = " . ($max + 1));
            } catch (\Throwable $e) {
                // Same as above.
            }
        }
    }

    public function down(): void
    {
        // Intentional no-op — we don't want to revert to the broken state.
    }
};
