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
        if (!Schema::hasColumn('owner_business_settings', 'hotel_id')) {
            Schema::table('owner_business_settings', function (Blueprint $table) {
                $table->index('owner_id'); // Add an explicit index to satisfy FK before dropping unique
                $table->dropUnique(['owner_id', 'module']);
                $table->unsignedBigInteger('hotel_id')->nullable()->after('owner_id');
                $table->unique(['owner_id', 'hotel_id', 'module'], 'obs_owner_hotel_module_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('owner_business_settings', function (Blueprint $table) {
            $table->dropUnique('obs_owner_hotel_module_unique');
            $table->dropColumn('hotel_id');
            $table->unique(['owner_id', 'module']);
            $table->dropIndex(['owner_id']);
        });
    }
};
