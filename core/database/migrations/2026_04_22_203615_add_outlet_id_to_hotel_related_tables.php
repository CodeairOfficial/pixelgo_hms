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
        // List of core hotel-related tables that should have outlet_id
        // These tables already have hotel_id, but we need outlet_id for the new business_outlets system
        $hotelTables = [
            'hotel_settings',
            'room_types',
            'rooms',
            'bookings',
            'booked_rooms',
            'guest_accounts',
            'vendor_websites',
            'website_pages',
            'website_sliders',
            'testimonials',
            'hotel_features',
            'website_faqs',
            'guest_wishlist',
            'newsletter_subscribers',
            'website_analytics',
            'tenant_custom_domains',
            'cleaning_workflows',
            'housekeeping_tasks',
            'maintenance_tickets',
            'system_backups',
            'staff_outlets',
            'custom_report_templates',
            'custom_report_generations',
            'custom_report_schedules',
        ];

        foreach ($hotelTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'outlet_id')) {
                        // Determine the position based on existing columns
                        if (Schema::hasColumn($tableName, 'hotel_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('hotel_id');
                        } elseif (Schema::hasColumn($tableName, 'owner_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id');
                        } else {
                            $table->unsignedBigInteger('outlet_id')->nullable();
                        }
                    }
                });
            }
        }

        // For the hotels table itself, we need to create business_outlets records
        // This will be handled in a separate data migration
        
        // Create foreign key constraints after all columns are added
        foreach ($hotelTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'outlet_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->foreign('outlet_id')->references('id')->on('business_outlets')->onDelete('cascade');
                });
            }
        }

        // Add indexes for performance
        foreach ($hotelTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'outlet_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    // Only add created_at index if the column exists
                    if (Schema::hasColumn($tableName, 'created_at')) {
                        $table->index(['outlet_id', 'created_at']);
                    }
                    
                    // Add status index for relevant tables
                    if (Schema::hasColumn($tableName, 'status') && Schema::hasColumn($tableName, 'created_at')) {
                        $table->index(['outlet_id', 'status', 'created_at']);
                    }
                    
                    // Add is_active index if the column exists
                    if (Schema::hasColumn($tableName, 'is_active')) {
                        $table->index(['outlet_id', 'is_active']);
                    }
                    
                    // Special indexes for specific tables
                    if ($tableName === 'bookings' && Schema::hasColumn('bookings', 'check_in') && Schema::hasColumn('bookings', 'status')) {
                        $table->index(['outlet_id', 'check_in', 'status']);
                    }
                    
                    if ($tableName === 'rooms' && Schema::hasColumn('rooms', 'room_type_id') && Schema::hasColumn('rooms', 'status')) {
                        $table->index(['outlet_id', 'room_type_id', 'status']);
                    }
                });
            }
        }

        // Create a data migration to populate outlet_id from hotel_id
        // We'll create business_outlets records for existing hotels
        if (Schema::hasTable('hotels') && Schema::hasTable('business_outlets')) {
            // This will be handled in a separate migration to avoid complexity
            // For now, just add the columns
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // List of hotel tables to remove outlet_id from
        $hotelTables = [
            'hotel_settings',
            'room_types',
            'rooms',
            'bookings',
            'booked_rooms',
            'guest_accounts',
            'vendor_websites',
            'website_pages',
            'website_sliders',
            'testimonials',
            'hotel_features',
            'website_faqs',
            'guest_wishlist',
            'newsletter_subscribers',
            'website_analytics',
            'tenant_custom_domains',
            'cleaning_workflows',
            'housekeeping_tasks',
            'maintenance_tickets',
            'system_backups',
            'staff_outlets',
            'custom_report_templates',
            'custom_report_generations',
            'custom_report_schedules',
        ];

        foreach ($hotelTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'outlet_id')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    // Try to drop foreign key if it exists
                    $table->dropForeign(['outlet_id']);
                    
                    // Try to drop indexes if they exist
                    $table->dropIndexIfExists($tableName . '_outlet_id_created_at_index');
                    $table->dropIndexIfExists($tableName . '_outlet_id_status_created_at_index');
                    $table->dropIndexIfExists($tableName . '_outlet_id_is_active_index');
                    $table->dropIndexIfExists($tableName . '_outlet_id_check_in_status_index');
                    $table->dropIndexIfExists($tableName . '_outlet_id_room_type_id_status_index');
                    
                    // Drop column
                    $table->dropColumn('outlet_id');
                });
            }
        }
    }
};
