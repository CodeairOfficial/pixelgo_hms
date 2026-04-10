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
        // Add columns to bar_orders
        Schema::table('bar_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('bar_orders', 'charge_to_room')) {
                $table->boolean('charge_to_room')->default(0)->after('booking_id');
            }
            if (!Schema::hasColumn('bar_orders', 'room_no_snapshot')) {
                $table->string('room_no_snapshot')->nullable()->after('charge_to_room');
            }
            if (!Schema::hasColumn('bar_orders', 'guest_name_snapshot')) {
                $table->string('guest_name_snapshot')->nullable()->after('room_no_snapshot');
            }
            if (!Schema::hasColumn('bar_orders', 'paid_amount')) {
                $table->decimal('paid_amount', 18, 8)->default(0)->after('total_amount');
            }
        });

        // Add columns to event_bookings
        Schema::table('event_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('event_bookings', 'charge_to_room')) {
                $table->boolean('charge_to_room')->default(0)->after('booking_id');
            }
            if (!Schema::hasColumn('event_bookings', 'room_no_snapshot')) {
                $table->string('room_no_snapshot')->nullable()->after('charge_to_room');
            }
            if (!Schema::hasColumn('event_bookings', 'guest_name_snapshot')) {
                $table->string('guest_name_snapshot')->nullable()->after('room_no_snapshot');
            }
        });

        // Add columns to resort_bookings
        Schema::table('resort_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('resort_bookings', 'booking_id')) {
                $table->unsignedBigInteger('booking_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('resort_bookings', 'charge_to_room')) {
                $table->boolean('charge_to_room')->default(0)->after('booking_id');
            }
            if (!Schema::hasColumn('resort_bookings', 'room_no_snapshot')) {
                $table->string('room_no_snapshot')->nullable()->after('charge_to_room');
            }
            if (!Schema::hasColumn('resort_bookings', 'guest_name_snapshot')) {
                $table->string('guest_name_snapshot')->nullable()->after('room_no_snapshot');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bar_orders', function (Blueprint $table) {
            $table->dropColumn(['charge_to_room', 'room_no_snapshot', 'guest_name_snapshot', 'paid_amount']);
        });

        Schema::table('event_bookings', function (Blueprint $table) {
            $table->dropColumn(['charge_to_room', 'room_no_snapshot', 'guest_name_snapshot']);
        });

        Schema::table('resort_bookings', function (Blueprint $table) {
            $table->dropColumn(['booking_id', 'charge_to_room', 'room_no_snapshot', 'guest_name_snapshot']);
        });
    }
};
