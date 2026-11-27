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
        Schema::create('pricing_logs', function (Blueprint $table) {
            $table->id();
            // bookings.id is bigint UNSIGNED; unsignedInteger (32-bit)
            // mismatches it and the FK fails with errno 150.
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('room_type_id');
            $table->unsignedBigInteger('owner_id');
            $table->date('booking_date');
            $table->enum('booking_type', ['daily', 'hourly', 'monthly']);
            $table->decimal('base_price', 10, 2);
            $table->decimal('final_price', 10, 2);
            $table->decimal('total_adjustment', 10, 2)->default(0);
            $table->json('applied_rules'); // array of rule details that were applied
            $table->json('calculation_details'); // detailed breakdown of price calculation
            $table->string('session_id')->nullable(); // for tracking guest calculations
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('set null');
            $table->foreign('room_type_id')->references('id')->on('room_types')->onDelete('cascade');
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            
            $table->index(['booking_date', 'room_type_id']);
            $table->index(['owner_id', 'booking_type']);
            $table->index(['session_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_logs');
    }
};