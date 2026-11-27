<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `booking_request_details`.
 *
 * Api BookingRequestController inserts rows with exactly these columns; BookingRequestDetail model computes totalFare/taxCharge from unit_fare, discount, tax_charge, total_amount.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('booking_request_details')) {
            return;
        }

        Schema::create('booking_request_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_request_id')->default(0);
            $table->unsignedBigInteger('room_type_id')->default(0);
            $table->integer('number_of_rooms')->default(1);
            $table->decimal('unit_fare', 28, 8)->default(0);
            $table->decimal('tax_charge', 28, 8)->default(0);
            $table->decimal('discount', 28, 8)->default(0);
            $table->decimal('total_amount', 28, 8)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_request_details');
    }
};
