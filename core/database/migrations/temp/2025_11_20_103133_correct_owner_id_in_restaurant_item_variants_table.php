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
        Schema::table('restaurant_item_variants', function (Blueprint $table) {
            if (Schema::hasColumn('restaurant_item_variants', 'vendor_id') && !Schema::hasColumn('restaurant_item_variants', 'owner_id')) {
                $table->renameColumn('vendor_id', 'owner_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_item_variants', function (Blueprint $table) {
            if (Schema::hasColumn('restaurant_item_variants', 'owner_id') && !Schema::hasColumn('restaurant_item_variants', 'vendor_id')) {
                $table->renameColumn('owner_id', 'vendor_id');
            }
        });
    }
};
