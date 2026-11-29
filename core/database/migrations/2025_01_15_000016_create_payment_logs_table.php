<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `payment_logs`.
 *
 * No migration in the repo ever created this table, yet Booking::
 * createPaymentLog() and the shift summary write/read it, and the
 * 2026_04_09_181057 migration adds transaction columns to it. Columns
 * are taken from Booking::createPaymentLog(). transaction_id,
 * payment_proof, status and gateway_name are NOT created here: the
 * 2026_04_09 migration adds them (guarded).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payment_logs')) {
            return;
        }

        Schema::create('payment_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->decimal('amount', 28, 8)->default(0);
            $table->string('type')->nullable();
            $table->string('payment_system')->nullable();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('action_by')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('set null');
            $table->foreign('action_by')->references('id')->on('owners')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_logs');
    }
};
