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
            // Base create already has booking_daily_price; only rename on
            // a database that still has the old booking_fare column.
            if (Schema::hasColumn('bookings', 'booking_fare') && !Schema::hasColumn('bookings', 'booking_daily_price')) {
                $table->renameColumn('booking_fare', 'booking_daily_price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->renameColumn('booking_daily_price', 'booking_fare');
        });
    }
};
