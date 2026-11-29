<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Offline KOT sync columns for restaurant_orders.
 *
 * MobileStaffSyncController::syncOfflineKot writes owner_id, outlet_id,
 * table_number, items_json, status='pending' and source on every synced
 * order, but the table had none of owner_id / table_number / items_json /
 * source (outlet_id is added by 2026_04_22_203010, so it is guarded here
 * and this migration is a no-op for it on a fresh install). Every save()
 * therefore threw an unknown-column error and the order was reported as
 * failed. Types match what the controller writes:
 *  - owner_id: unsignedBigInteger, nullable (auth id or parent owner id)
 *  - outlet_id: unsignedBigInteger, nullable (validated as integer)
 *  - table_number: string (validated as string)
 *  - items_json: json (json_encode of the items array)
 *  - source: string ('mobile_waiter_offline_sync')
 *
 * The status enum is widened in the same migration: the controller writes
 * status 'pending' and the kitchen board
 * (RestaurantExtApiController::kitchen) reads 'pending'/'preparing'/
 * 'ready', but the original enum only allowed
 * open/in_kitchen/served/billed/paid, so even with the new columns every
 * sync save would still fail. Existing values are kept.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('restaurant_orders')) {
            return;
        }

        Schema::table('restaurant_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_orders', 'owner_id')) {
                $table->unsignedBigInteger('owner_id')->nullable()->after('vendor_id');
            }
            if (!Schema::hasColumn('restaurant_orders', 'outlet_id')) {
                $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id');
            }
            if (!Schema::hasColumn('restaurant_orders', 'table_number')) {
                $table->string('table_number', 50)->nullable()->after('table_id');
            }
            if (!Schema::hasColumn('restaurant_orders', 'items_json')) {
                $table->json('items_json')->nullable()->after('table_number');
            }
            if (!Schema::hasColumn('restaurant_orders', 'source')) {
                $table->string('source', 50)->nullable()->after('items_json');
            }
        });

        DB::statement("ALTER TABLE `restaurant_orders` MODIFY `status` ENUM('open','pending','preparing','ready','in_kitchen','served','billed','paid') NOT NULL DEFAULT 'open'");
    }

    public function down(): void
    {
        if (!Schema::hasTable('restaurant_orders')) {
            return;
        }

        Schema::table('restaurant_orders', function (Blueprint $table) {
            foreach (['source', 'items_json', 'table_number', 'outlet_id', 'owner_id'] as $column) {
                if (Schema::hasColumn('restaurant_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        try {
            DB::statement("ALTER TABLE `restaurant_orders` MODIFY `status` ENUM('open','in_kitchen','served','billed','paid') NOT NULL DEFAULT 'open'");
        } catch (\Throwable $e) {
            // Rows using the widened values block the narrowing; leave it.
        }
    }
};
