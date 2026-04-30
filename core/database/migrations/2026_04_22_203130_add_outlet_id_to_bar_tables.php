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
        // List of bar tables that need outlet_id
        $barTables = [
            'bar_categories',
            'bar_items',
            'bar_variants',
            'bar_tables',
            'bar_orders',
            'bar_order_items',
            'bar_stock_logs',
        ];

        foreach ($barTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'outlet_id')) {
                        // Determine the position based on existing columns
                        if (Schema::hasColumn($tableName, 'owner_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id');
                        } elseif (Schema::hasColumn($tableName, 'vendor_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('vendor_id');
                        } else {
                            $table->unsignedBigInteger('outlet_id')->nullable();
                        }
                    }
                });
            }
        }

        // Note: Foreign key constraints and indexes will be added in a separate migration
        // after verifying data consistency and business logic requirements
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // List of bar tables to remove outlet_id from
        $barTables = [
            'bar_categories',
            'bar_items',
            'bar_variants',
            'bar_tables',
            'bar_orders',
            'bar_order_items',
            'bar_stock_logs',
        ];

        foreach ($barTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'outlet_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    // Drop column
                    $table->dropColumn('outlet_id');
                });
            }
        }
    }
};
