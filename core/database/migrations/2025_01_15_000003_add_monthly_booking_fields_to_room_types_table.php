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
            // Base create already has daily_price (the old `fare` column
            // was renamed in the file); only rename on a database that
            // still has the old name.
            if (Schema::hasColumn('room_types', 'fare') && !Schema::hasColumn('room_types', 'daily_price')) {
                $table->renameColumn('fare', 'daily_price');
            }

            // Add monthly pricing fields (guarded: base create already
            // contains monthly_price / is_monthly_enabled).
            if (!Schema::hasColumn('room_types', 'monthly_price')) {
                $table->decimal('monthly_price', 28, 8)->default(0)->after('hourly_price');
            }
            if (!Schema::hasColumn('room_types', 'is_daily_enabled')) {
                $table->boolean('is_daily_enabled')->default(true)->after('is_hourly_enabled');
            }
            if (!Schema::hasColumn('room_types', 'is_monthly_enabled')) {
                $table->boolean('is_monthly_enabled')->default(false)->after('is_daily_enabled');
            }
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