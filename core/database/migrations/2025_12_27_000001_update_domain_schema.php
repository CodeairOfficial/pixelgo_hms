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
        // 1. Add primary_domain to owners table
        Schema::table('owners', function (Blueprint $table) {
            if (!Schema::hasColumn('owners', 'primary_domain')) {
                $table->string('primary_domain')->nullable()->after('email');
            }
        });

        // 2. Modify custom_domains table to match requirements
        // Since we are changing the structure significantly, we might want to drop and recreate or modify
        // But given it was created in 2025_01_26 (recently), we can modify it.
        // However, user provided a "Minimal Data Model" which is quite different.
        
        Schema::table('custom_domains', function (Blueprint $table) {
             if (Schema::hasColumn('custom_domains', 'owner_id')) {
                $table->dropForeign(['owner_id']);
                $table->dropColumn('owner_id');
             }
             
             if (!Schema::hasColumn('custom_domains', 'hotel_id')) {
                $table->unsignedBigInteger('hotel_id')->after('id');
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
             }

             if (!Schema::hasColumn('custom_domains', 'type')) {
                $table->enum('type', ['vendor_subdomain', 'standalone'])->default('standalone')->after('domain');
             }

             if (!Schema::hasColumn('custom_domains', 'status')) {
                $table->string('status')->default('pending')->after('type');
             }
        });
        
        // 3. Clean up vendor_websites if needed (Optional, but user asked to eliminate duplicates)
        // We will keep them for now to avoid data loss until migration logic is fully implemented in code
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->dropColumn('primary_domain');
        });

        Schema::table('custom_domains', function (Blueprint $table) {
            $table->dropForeign(['hotel_id']);
            $table->dropColumn('hotel_id');
            $table->dropColumn('type');
            $table->dropColumn('status');
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
        });
    }
};
