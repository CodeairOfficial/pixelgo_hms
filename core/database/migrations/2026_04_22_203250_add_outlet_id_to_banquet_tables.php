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
        // List of banquet tables that need outlet_id
        $banquetTables = [
            'banquet_bookings',
            // Add other banquet tables if they exist in the future
        ];

        foreach ($banquetTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'outlet_id')) {
                        // Determine the position based on existing columns
                        if (Schema::hasColumn($tableName, 'owner_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id');
                        } elseif (Schema::hasColumn($tableName, 'vendor_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('vendor_id');
                        } else {
                            $table->unsignedBigInteger('outlet_id')->nullable();
                        }
                    }
                });
            }
        }

        // Also check for any other tables that might be banquet-related
        // Search for tables with 'venue' or 'event' in the name
        $additionalTables = [
            'event_bookings',
            'venue_bookings',
            'banquet_venues',
            'banquet_packages',
        ];

        foreach ($additionalTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'outlet_id')) {
                        if (Schema::hasColumn($tableName, 'owner_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id');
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
        // List of all banquet-related tables
        $allTables = [
            'banquet_bookings',
            'event_bookings',
            'venue_bookings',
            'banquet_venues',
            'banquet_packages',
        ];

        foreach ($allTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'outlet_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    // Drop column
                    $table->dropColumn('outlet_id');
                });
            }
        }
    }
};
