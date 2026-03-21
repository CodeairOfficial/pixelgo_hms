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
        Schema::table('restaurant_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_categories', 'owner_id')) {
                $table->unsignedBigInteger('owner_id')->after('id');
            }
        });
        Schema::table('restaurant_groups', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_groups', 'owner_id')) {
                $table->unsignedBigInteger('owner_id')->after('id');
            }
        });
        Schema::table('restaurant_inventory_items', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_inventory_items', 'owner_id')) {
                $table->unsignedBigInteger('owner_id')->after('id');
            }
        });
        Schema::table('restaurant_item_variants', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_item_variants', 'owner_id')) {
                $table->unsignedBigInteger('owner_id')->after('id');
            }
        });
        Schema::table('restaurant_items', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_items', 'owner_id')) {
                $table->unsignedBigInteger('owner_id')->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_categories', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
        Schema::table('restaurant_groups', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
        Schema::table('restaurant_inventory_items', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
        Schema::table('restaurant_item_variants', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
        Schema::table('restaurant_items', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
    }
};
