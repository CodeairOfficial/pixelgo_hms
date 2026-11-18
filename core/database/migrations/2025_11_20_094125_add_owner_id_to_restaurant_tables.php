<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * S5 (D1): RECONSTRUCTION — the original file for this migration
     * (2025_11_20_094125_add_owner_id_to_restaurant_tables) is lost:
     * it is recorded as Ran in the migrations table but exists in no
     * commit reachable from beta (searched git log -S and the trees at
     * 80194c978 / a1f1c0e47 / f6aa17ada / f144347e0). It is rebuilt here
     * from what the live schema shows: the three restaurant tables that
     * carry owner_id and are NOT covered by the sibling migration
     * 2025_11_20_102554 (which adds owner_id to the other nine
     * restaurant_* tables). Guarded, so it is a no-op where the column
     * already exists.
     */
    public function up(): void
    {
        $tables = [
            'restaurant_items',
            'restaurant_categories',
            'restaurant_groups',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'owner_id')) {
                        $table->unsignedBigInteger('owner_id')->after('id')->nullable();
                    }
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'restaurant_items',
            'restaurant_categories',
            'restaurant_groups',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'owner_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('owner_id');
                });
            }
        }
    }
};
