<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `booking_action_histories`.
 *
 * No migration in the repo ever created this table, yet the
 * BookingActionHistory model, Booking::createActionHistory() and the
 * bookingActionRecord() helper all write to it, and two later migrations
 * alter it (2025_01_16_000003 adds an index on `remark`,
 * 2025_11_21_000003 fixes the id auto-increment). Live must have had it
 * created outside migrations. Columns are taken from the model fillable
 * plus the fields the code actually assigns (owner_id, details).
 * The `remark` index is NOT created here: 2025_01_16_000003 adds it.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('booking_action_histories')) {
            return;
        }

        Schema::create('booking_action_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('room_id')->nullable();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->string('action_type')->nullable();
            $table->string('remark')->nullable();
            $table->text('details')->nullable();
            $table->unsignedBigInteger('action_by')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('set null');
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('set null');
            $table->foreign('action_by')->references('id')->on('owners')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_action_histories');
    }
};
