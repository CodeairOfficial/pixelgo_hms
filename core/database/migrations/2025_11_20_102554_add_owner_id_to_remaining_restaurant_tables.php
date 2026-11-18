<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'restaurant_areas',
            'restaurant_damages',
            'restaurant_inventory_items',
            'restaurant_inventory_movements',
            'restaurant_orders',
            'restaurant_order_items',
            'restaurant_returns',
            'restaurant_tables',
            'restaurant_waste_logs',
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
            'restaurant_areas',
            'restaurant_damages',
            'restaurant_inventory_items',
            'restaurant_inventory_movements',
            'restaurant_orders',
            'restaurant_order_items',
            'restaurant_returns',
            'restaurant_tables',
            'restaurant_waste_logs',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (Schema::hasColumn($tableName, 'owner_id')) {
                        $table->dropColumn('owner_id');
                    }
                });
            }
        }
    }
};
