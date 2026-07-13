<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "Starting Outlet ID alignment script...\n";

$owners = DB::table('owners')->get();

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

$barTables = [
    'bar_categories',
    'bar_items',
    'bar_variants',
    'bar_tables',
    'bar_orders',
    'bar_order_items',
    'bar_stock_logs',
];

foreach ($owners as $owner) {
    echo "\nProcessing Owner: {$owner->email} (ID: {$owner->id})\n";

    // 1. Restaurant Outlet
    $restaurantOutlet = DB::table('business_outlets')
        ->where('owner_id', $owner->id)
        ->where('module', 'restaurant')
        ->first();

    if ($restaurantOutlet) {
        echo "Found Restaurant Outlet ID: {$restaurantOutlet->id}\n";
        foreach ($restaurantTables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'outlet_id')) {
                // Determine owner/vendor column
                $ownerCol = Schema::hasColumn($table, 'owner_id') ? 'owner_id' : (Schema::hasColumn($table, 'vendor_id') ? 'vendor_id' : null);
                if ($ownerCol) {
                    $affected = DB::table($table)
                        ->where($ownerCol, $owner->id)
                        ->where(function($q) {
                            $q->whereNull('outlet_id')->orWhere('outlet_id', 0);
                        })
                        ->update(['outlet_id' => $restaurantOutlet->id]);

                    if ($affected > 0) {
                        echo "  - Table '{$table}': Updated {$affected} rows to outlet_id={$restaurantOutlet->id}\n";
                    }
                }
            }
        }
    } else {
        echo "No Restaurant Outlet found for this owner.\n";
    }

    // 2. Bar Outlet
    $barOutlet = DB::table('business_outlets')
        ->where('owner_id', $owner->id)
        ->where('module', 'bar')
        ->first();

    if ($barOutlet) {
        echo "Found Bar Outlet ID: {$barOutlet->id}\n";
        foreach ($barTables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'outlet_id')) {
                // Determine owner/vendor column
                $ownerCol = Schema::hasColumn($table, 'owner_id') ? 'owner_id' : (Schema::hasColumn($table, 'vendor_id') ? 'vendor_id' : null);
                if ($ownerCol) {
                    $affected = DB::table($table)
                        ->where($ownerCol, $owner->id)
                        ->where(function($q) {
                            $q->whereNull('outlet_id')->orWhere('outlet_id', 0);
                        })
                        ->update(['outlet_id' => $barOutlet->id]);

                    if ($affected > 0) {
                        echo "  - Table '{$table}': Updated {$affected} rows to outlet_id={$barOutlet->id}\n";
                    }
                }
            }
        }
    } else {
        echo "No Bar Outlet found for this owner.\n";
    }
}

echo "\nOutlet ID alignment complete!\n";
