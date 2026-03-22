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
        Schema::create('event_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('venue_id')->nullable();
            $table->unsignedBigInteger('package_id')->nullable();
            $table->string('event_name')->nullable();
            $table->date('event_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->integer('guest_count')->nullable();
            $table->decimal('hall_price', 28, 8)->default(0);
            $table->decimal('catering_price', 28, 8)->default(0);
            $table->decimal('decoration_price', 28, 8)->default(0);
            $table->decimal('subtotal', 28, 8)->default(0);
            $table->decimal('discount', 28, 8)->default(0);
            $table->decimal('tax', 28, 8)->default(0);
            $table->decimal('total_amount', 28, 8)->default(0);
            $table->decimal('paid_amount', 28, 8)->default(0);
            $table->string('status')->default('pending');
            $table->string('booking_number')->nullable();
            $table->string('invoice_number')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable()->comment('Hotel Booking ID for Master Ledger');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_bookings');
    }
};
