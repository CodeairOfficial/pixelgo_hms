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
        // List of resort tables that need outlet_id
        $resortTables = [
            'resort_activities',
            'resort_packages',
            'resort_bookings',
            'resort_booking_activities',
            'resort_settings',
        ];

        foreach ($resortTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'outlet_id')) {
                        // Determine the position based on existing columns
                        if (Schema::hasColumn($tableName, 'owner_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id');
                        } elseif (Schema::hasColumn($tableName, 'hotel_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('hotel_id');
                        } elseif ($tableName === 'resort_settings' && Schema::hasColumn('resort_settings', 'hotel_id')) {
                            // For resort_settings, hotel_id is actually the outlet reference
                            // We'll keep both columns for backward compatibility
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('hotel_id');
                        } else {
                            $table->unsignedBigInteger('outlet_id')->nullable();
                        }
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
        // List of resort tables to remove outlet_id from
        $resortTables = [
            'resort_activities',
            'resort_packages',
            'resort_bookings',
            'resort_booking_activities',
            'resort_settings',
        ];

        foreach ($resortTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'outlet_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    // Drop column
                    $table->dropColumn('outlet_id');
                });
            }
        }
    }
};
