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
        // List of restaurant tables that need outlet_id
        $restaurantTables = [
            'restaurant_categories',
            'restaurant_groups',
            'restaurant_items',
            'restaurant_item_variants',
            'restaurant_inventory_items',
            'restaurant_inventory_movements',
            'restaurant_areas',
            'restaurant_tables',
            'restaurant_orders',
            'restaurant_order_items',
            'restaurant_returns',
            'restaurant_damages',
            'restaurant_waste_logs',
            'restaurant_order_payments',
            'restaurant_purchases',
            'restaurant_purchase_items',
            'restaurant_suppliers',
            'booking_restaurant_charges',
        ];

        foreach ($restaurantTables as $tableName) {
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

        // Also add outlet_id to tables that have vendor_id instead of owner_id
        $vendorIdTables = [
            'restaurant_orders' => 'vendor_id',
            'restaurant_items' => 'vendor_id',
        ];

        foreach ($vendorIdTables as $tableName => $vendorColumn) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, $vendorColumn)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName, $vendorColumn) {
                    if (!Schema::hasColumn($tableName, 'outlet_id')) {
                        $table->unsignedBigInteger('outlet_id')->nullable()->after($vendorColumn);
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
        // List of restaurant tables to remove outlet_id from
        $restaurantTables = [
            'restaurant_categories',
            'restaurant_groups',
            'restaurant_items',
            'restaurant_item_variants',
            'restaurant_inventory_items',
            'restaurant_inventory_movements',
            'restaurant_areas',
            'restaurant_tables',
            'restaurant_orders',
            'restaurant_order_items',
            'restaurant_returns',
            'restaurant_damages',
            'restaurant_waste_logs',
            'restaurant_order_payments',
            'restaurant_purchases',
            'restaurant_purchase_items',
            'restaurant_suppliers',
            'booking_restaurant_charges',
        ];

        foreach ($restaurantTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'outlet_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    // Drop column
                    $table->dropColumn('outlet_id');
                });
            }
        }
    }
};
