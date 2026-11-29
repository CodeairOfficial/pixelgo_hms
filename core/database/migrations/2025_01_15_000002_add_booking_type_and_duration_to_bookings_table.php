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
            // Base create already contains these columns (squashed in
            // later); guard so a fresh install does not duplicate them.
            if (!Schema::hasColumn('bookings', 'booking_type')) {
                $table->enum('booking_type', ['daily', 'hourly'])->default('daily')->after('booking_number');
            }
            if (!Schema::hasColumn('bookings', 'duration_hours')) {
                $table->integer('duration_hours')->nullable()->after('booking_type');
            }
            if (!Schema::hasColumn('bookings', 'duration_days')) {
                $table->integer('duration_days')->nullable()->after('duration_hours');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['booking_type', 'duration_hours', 'duration_days']);
        });
    }
};