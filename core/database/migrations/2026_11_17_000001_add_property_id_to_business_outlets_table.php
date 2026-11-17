<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Phase 1 (Vendor Hierarchy & Switcher):
     * Add property_id to business_outlets linking outlets directly to
     * a property (Hotel). Backfill existing outlets from hotel_id.
     * Strictly additive and non-destructive.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('business_outlets', 'property_id')) {
            Schema::table('business_outlets', function (Blueprint $table) {
                $table->unsignedBigInteger('property_id')->nullable()->after('hotel_id')->index();
            });

            // Backfill from hotel_id where set
            DB::statement("UPDATE business_outlets SET property_id = hotel_id WHERE hotel_id IS NOT NULL AND (property_id IS NULL OR property_id = 0)");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('business_outlets', 'property_id')) {
            Schema::table('business_outlets', function (Blueprint $table) {
                $table->dropColumn('property_id');
            });
        }
    }
};
