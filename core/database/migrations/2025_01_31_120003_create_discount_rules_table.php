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
        Schema::create('discount_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('room_type_id')->nullable(); // null means applies to all room types
            $table->string('name'); // e.g., "Early Bird 30 Days", "Last Minute 24 Hours"
            $table->text('description')->nullable();
            $table->enum('discount_type', ['early_bird', 'last_minute', 'group_booking', 'length_of_stay', 'custom']);
            $table->integer('days_in_advance_min')->nullable(); // for early bird (minimum days)
            $table->integer('days_in_advance_max')->nullable(); // for early bird (maximum days)
            $table->integer('hours_before_checkin')->nullable(); // for last minute discounts
            $table->integer('minimum_rooms')->nullable(); // for group bookings
            $table->integer('minimum_nights')->nullable(); // for length of stay discounts
            $table->enum('pricing_type', ['percentage', 'fixed_amount'])->default('percentage');
            $table->decimal('discount_value', 10, 2)->default(0); // percentage or fixed amount
            $table->decimal('maximum_discount_amount', 10, 2)->nullable(); // cap for percentage discounts
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->json('applicable_booking_types')->nullable(); // ['daily', 'hourly', 'monthly']
            $table->json('applicable_days')->nullable(); // ['monday', 'tuesday', ...] or null for all days
            $table->boolean('combinable_with_other_discounts')->default(false);
            $table->integer('priority')->default(1); // higher number = higher priority
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('room_type_id')->references('id')->on('room_types')->onDelete('cascade');
            
            $table->index(['owner_id', 'discount_type', 'is_active']);
            $table->index(['room_type_id', 'valid_from', 'valid_until']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discount_rules');
    }
};