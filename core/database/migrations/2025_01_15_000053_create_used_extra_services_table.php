<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `used_extra_services`.
 *
 * Owner BookingExtraServiceController inserts exactly owner_id, action_by, booking_id, extra_service_id, room_id, booked_room_id, qty, unit_price, total_amount, service_date; the model belongsTo booking, extraService, room, bookedRoom (Room) and actionBy (Owner).
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('used_extra_services')) {
            return;
        }

        Schema::create('used_extra_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('action_by')->nullable();
            $table->unsignedBigInteger('booking_id')->default(0);
            $table->unsignedBigInteger('extra_service_id')->default(0);
            $table->unsignedBigInteger('room_id')->nullable();
            $table->unsignedBigInteger('booked_room_id')->nullable();
            $table->integer('qty')->default(1);
            $table->decimal('unit_price', 28, 8)->default(0);
            $table->decimal('total_amount', 28, 8)->default(0);
            $table->date('service_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('used_extra_services');
    }
};
