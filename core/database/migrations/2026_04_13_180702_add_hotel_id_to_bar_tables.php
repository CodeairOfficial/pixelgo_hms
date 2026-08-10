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
            'bar_items',
            'bar_categories',
            'bar_tables',
            'bar_orders',
            'bar_order_items',
            'bar_stock_logs',
            'bar_variants'
        ];

        foreach ($tables as $t) {
            if (Schema::hasTable($t) && !Schema::hasColumn($t, 'hotel_id')) {
                Schema::table($t, function (Blueprint $table) use ($t) {
                    if (Schema::hasColumn($t, 'owner_id')) {
                        $table->unsignedBigInteger('hotel_id')->nullable()->after('owner_id');
                    } else {
                        $table->unsignedBigInteger('hotel_id')->nullable();
                    }
                    $table->index(['hotel_id']);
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
            'bar_items',
            'bar_categories',
            'bar_tables',
            'bar_orders',
            'bar_order_items',
            'bar_stock_logs',
            'bar_variants'
        ];

        foreach ($tables as $t) {
            if (Schema::hasTable($t) && Schema::hasColumn($t, 'hotel_id')) {
                Schema::table($t, function (Blueprint $table) use ($t) {
                    $table->dropIndex(['hotel_id']);
                    $table->dropColumn('hotel_id');
                });
            }
        }
    }
};
