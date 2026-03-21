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
        Schema::table('room_types', function (Blueprint $table) {
            // Rename fare to daily_price for clarity
            $table->renameColumn('fare', 'daily_price');
            
            // Add monthly pricing fields
            $table->decimal('monthly_price', 28, 8)->default(0)->after('hourly_price');
            $table->boolean('is_daily_enabled')->default(true)->after('is_hourly_enabled');
            $table->boolean('is_monthly_enabled')->default(false)->after('is_daily_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_types', function (Blueprint $table) {
            $table->renameColumn('daily_price', 'fare');
            $table->dropColumn(['monthly_price', 'is_daily_enabled', 'is_monthly_enabled']);
        });
    }
};