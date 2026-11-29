<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `booking_requests`.
 *
 * Api BookingRequestController creates rows (owner_id, user_id, total_adult, total_child, check_in, check_out, total_amount, contact_info); BookingRequest model casts room_type_details and contact_info to object and scopes on status (pending 0, approved 1, canceled 3).
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('booking_requests')) {
            return;
        }

        Schema::create('booking_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('user_id')->default(0);
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->integer('total_adult')->default(0);
            $table->integer('total_child')->default(0);
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->decimal('total_amount', 28, 8)->default(0);
            $table->text('room_type_details')->nullable();
            $table->text('contact_info')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_requests');
    }
};
