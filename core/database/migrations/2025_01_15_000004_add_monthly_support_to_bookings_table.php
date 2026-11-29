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
        Schema::table('bookings', function (Blueprint $table) {
            // Update booking_type enum to include monthly
            $table->dropColumn('booking_type');
        });
        
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('booking_type', ['daily', 'hourly', 'monthly'])->default('daily')->after('booking_number');
            // Base create already contains duration_months.
            if (!Schema::hasColumn('bookings', 'duration_months')) {
                $table->integer('duration_months')->nullable()->after('duration_days');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['booking_type', 'duration_months']);
        });
        
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('booking_type', ['daily', 'hourly'])->default('daily')->after('booking_number');
        });
    }
};