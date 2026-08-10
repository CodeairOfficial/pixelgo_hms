<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('restaurant_items', 'has_variants')) {
            Schema::table('restaurant_items', function (Blueprint $table) {
                $table->boolean('has_variants')->default(0)->after('price');
            });

            // Populate has_variants for existing items
            $itemsWithVariants = DB::table('restaurant_item_variants')
                ->select('item_id')
                ->distinct()
                ->pluck('item_id');

            DB::table('restaurant_items')
                ->whereIn('id', $itemsWithVariants)
                ->update(['has_variants' => 1]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_items', function (Blueprint $table) {
            $table->dropColumn('has_variants');
        });
    }
};
