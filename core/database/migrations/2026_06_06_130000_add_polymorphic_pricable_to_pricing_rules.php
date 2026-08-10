<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Sprint 2.1 — generalise pricing rules from hotel-only to polymorphic.
 *
 * Before this migration, four rule tables (seasonal / demand / discount /
 * corporate) all referenced room_types directly via `room_type_id`. Resort
 * and Banquet vendors had no pricing engine at all — the user explicitly
 * asked for that to change.
 *
 * After this migration each rule row carries `(pricable_type, pricable_id)`
 * — a Laravel polymorphic FK — so a rule can target:
 *   - "room_type"      → App\Models\RoomType        (existing behaviour)
 *   - "resort_package" → App\Models\ResortPackage   (new)
 *   - "event_venue"    → App\Models\EventVenue      (banquet — new)
 *
 * The legacy `room_type_id` column stays nullable for back-compat (older
 * Flutter builds still post that field). Controllers normalise: if either
 * the polymorphic pair or `room_type_id` is provided, the row is saved
 * with the polymorphic pair populated.
 */
return new class extends Migration
{
    /** Tables receiving the polymorphic columns. */
    private array $tables = [
        'seasonal_pricing_rules',
        'demand_pricing_rules',
        'discount_rules',
        'corporate_rates',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $t) use ($table) {
                if (!Schema::hasColumn($table, 'pricable_type')) {
                    $t->string('pricable_type', 64)->nullable()->after('owner_id');
                }
                if (!Schema::hasColumn($table, 'pricable_id')) {
                    $t->unsignedBigInteger('pricable_id')->nullable()->after('pricable_type');
                }
            });

            $idxName = $table . '_pricable_idx';
            try {
                $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$idxName]);
                if (empty($exists)) {
                    Schema::table($table, function (Blueprint $t) use ($idxName) {
                        $t->index(['pricable_type', 'pricable_id'], $idxName);
                    });
                }
            } catch (\Exception $e) {}

            // Backfill: every existing row keyed off room_type_id is a
            // hotel room rule. Promote it to the new polymorphic shape so
            // the new controllers see a uniform column set.
            if (Schema::hasColumn($table, 'room_type_id')) {
                DB::table($table)
                    ->whereNotNull('room_type_id')
                    ->whereNull('pricable_type')
                    ->update([
                        'pricable_type' => 'room_type',
                        'pricable_id'   => DB::raw('room_type_id'),
                    ]);
            }

            // Drop NOT-NULL on room_type_id if the column is still required —
            // resort/banquet rules will leave it empty going forward.
            // Wrap in try/catch because some MySQL configs need doctrine/dbal.
            if (Schema::hasColumn($table, 'room_type_id')) {
                try {
                    DB::statement("ALTER TABLE `$table` MODIFY `room_type_id` BIGINT UNSIGNED NULL");
                } catch (\Throwable $e) {
                    // Driver-specific; skip silently.
                }
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            Schema::table($table, function (Blueprint $t) use ($table) {
                try {
                    $t->dropIndex($table . '_pricable_idx');
                } catch (\Throwable $e) {
                    // index may already be gone.
                }
                if (Schema::hasColumn($table, 'pricable_type')) {
                    $t->dropColumn('pricable_type');
                }
                if (Schema::hasColumn($table, 'pricable_id')) {
                    $t->dropColumn('pricable_id');
                }
            });
        }
    }
};
