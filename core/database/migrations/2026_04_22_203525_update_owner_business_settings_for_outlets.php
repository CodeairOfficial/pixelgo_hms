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
        // Simplified migration: just ensure outlet_id column exists
        // We cannot drop the unique constraint due to foreign key dependencies
        // Business logic for multiple outlets will be handled in application layer
        
        if (Schema::hasTable('owner_business_settings')) {
            // Add outlet_id column if it doesn't exist
            Schema::table('owner_business_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('owner_business_settings', 'outlet_id')) {
                    $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id');
                }
            });
            
            // Note: We cannot drop the existing unique constraint ['owner_id', 'module']
            // because it's referenced by foreign keys. This will be handled in application logic.
            // For now, we'll just add the column and let the application handle the logic.
            
            // Add foreign key to business_outlets if the table exists
            if (Schema::hasTable('business_outlets')) {
                Schema::table('owner_business_settings', function (Blueprint $table) {
                    $table->foreign('outlet_id')->references('id')->on('business_outlets')->onDelete('cascade');
                });
            }
            
            // Add indexes for performance
            Schema::table('owner_business_settings', function (Blueprint $table) {
                $table->index(['owner_id', 'outlet_id']);
                $table->index(['module', 'outlet_id']);
            });
        }

        // Also update any other business settings tables if they exist
        $otherBusinessSettingsTables = [
            'business_settings',
            'vendor_settings',
            'outlet_settings',
        ];

        foreach ($otherBusinessSettingsTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'outlet_id')) {
                        if (Schema::hasColumn($tableName, 'owner_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id');
                        } elseif (Schema::hasColumn($tableName, 'vendor_id')) {
                            $table->unsignedBigInteger('outlet_id')->nullable()->after('vendor_id');
                        } else {
                            $table->unsignedBigInteger('outlet_id')->nullable();
                        }
                    }
                });
                
                // Add foreign key if business_outlets table exists
                if (Schema::hasTable('business_outlets') && Schema::hasColumn($tableName, 'outlet_id')) {
                    Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                        $table->foreign('outlet_id')->references('id')->on('business_outlets')->onDelete('cascade');
                    });
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive migration: we don't drop columns in rollback
        // to maintain data integrity
        
        if (Schema::hasTable('owner_business_settings')) {
            // Drop foreign key if it exists
            Schema::table('owner_business_settings', function (Blueprint $table) {
                $table->dropForeign(['outlet_id']);
            });
            
            // Drop indexes if they exist
            Schema::table('owner_business_settings', function (Blueprint $table) {
                $table->dropIndex(['owner_id', 'outlet_id']);
                $table->dropIndex(['module', 'outlet_id']);
            });
            
            // Note: We do NOT drop the outlet_id column to maintain data integrity
            // This is a non-destructive migration
        }

        // Reverse changes for other business settings tables
        $otherBusinessSettingsTables = [
            'business_settings',
            'vendor_settings',
            'outlet_settings',
        ];

        foreach ($otherBusinessSettingsTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'outlet_id')) {
                // Drop foreign key if it exists
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->dropForeign(['outlet_id']);
                });
                
                // Note: We do NOT drop the outlet_id column to maintain data integrity
            }
        }
    }
};
