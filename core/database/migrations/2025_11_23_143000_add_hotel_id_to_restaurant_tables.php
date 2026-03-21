<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'restaurant_items',
            'restaurant_item_variants',
            'restaurant_categories',
            'restaurant_groups',
            'restaurant_areas',
            'restaurant_tables',
            'restaurant_orders',
            'restaurant_order_items',
            'restaurant_order_payments',
            'restaurant_inventory_items',
            'restaurant_inventory_movements',
            'restaurant_waste_logs',
            'restaurant_damages',
            'restaurant_returns',
            'restaurant_suppliers',
            'restaurant_purchases',
            'restaurant_purchase_items'
        ];
        foreach ($tables as $t) {
            if (Schema::hasTable($t) && !Schema::hasColumn($t, 'hotel_id')) {
                Schema::table($t, function (Blueprint $table) use ($t) {
                    if (Schema::hasColumn($t, 'vendor_id')) {
                        $table->unsignedBigInteger('hotel_id')->nullable()->after('vendor_id');
                        $table->index(['vendor_id', 'hotel_id']);
                    } else {
                        $table->unsignedBigInteger('hotel_id')->nullable();
                        $table->index(['hotel_id']);
                    }
                });
            }
        }

        $hotels = DB::table('hotels')->select('id','owner_id','is_default')->orderByDesc('is_default')->orderBy('id')->get()->groupBy('owner_id');
        foreach ($tables as $t) {
            if (Schema::hasTable($t)) {
                $ownerCol = Schema::hasColumn($t, 'vendor_id') ? 'vendor_id' : (Schema::hasColumn($t, 'owner_id') ? 'owner_id' : null);
                if (!$ownerCol) { continue; }
                $ownerIds = DB::table($t)->select($ownerCol)->distinct()->pluck($ownerCol);
                foreach ($ownerIds as $oid) {
                    $list = $hotels[$oid] ?? null;
                    $hid = $list ? ($list->first()->id) : null;
                    if ($hid) {
                        DB::table($t)->where($ownerCol, $oid)->update(['hotel_id' => $hid]);
                    }
                }
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'restaurant_items',
            'restaurant_item_variants',
            'restaurant_categories',
            'restaurant_groups',
            'restaurant_areas',
            'restaurant_tables',
            'restaurant_orders',
            'restaurant_order_items',
            'restaurant_order_payments',
            'restaurant_inventory_items',
            'restaurant_inventory_movements',
            'restaurant_waste_logs',
            'restaurant_damages',
            'restaurant_returns',
            'restaurant_suppliers',
            'restaurant_purchases',
            'restaurant_purchase_items'
        ];
        foreach ($tables as $t) {
            if (Schema::hasTable($t) && Schema::hasColumn($t, 'hotel_id')) {
                Schema::table($t, function (Blueprint $table) use ($t) {
                    if (Schema::hasColumn($t, 'vendor_id')) {
                        $table->dropIndex(['vendor_id', 'hotel_id']);
                    } else {
                        $table->dropIndex(['hotel_id']);
                    }
                    $table->dropColumn('hotel_id');
                });
            }
        }
    }
};
