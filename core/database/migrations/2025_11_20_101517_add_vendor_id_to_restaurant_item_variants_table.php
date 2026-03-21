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
            if (!Schema::hasColumn('restaurant_item_variants', 'vendor_id')) {
                $table->unsignedBigInteger('vendor_id')->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_item_variants', function (Blueprint $table) {
            $table->dropColumn('vendor_id');
        });
    }
};
