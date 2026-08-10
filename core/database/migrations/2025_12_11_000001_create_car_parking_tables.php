<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Car Parking Zones
        Schema::create('cp_zones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('zone_type')->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });

        // 2. Car Parking Slots
        Schema::create('cp_slots', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('slot_type')->nullable(); // e.g. "Slot A1"
            $table->foreignId('zone_id')->constrained('cp_zones')->onDelete('cascade');
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });

        // 3. Car Parking Vehicle Types
        Schema::create('cp_vehicle_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('vehicle_type')->nullable(); // e.g. "Car", "Bike"
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });

        // 4. Car Parking Settings (Pricing)
        Schema::create('cp_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->foreignId('zone_id')->nullable()->constrained('cp_zones')->onDelete('cascade');
            $table->foreignId('vehicle_type_id')->nullable()->constrained('cp_vehicle_types')->onDelete('cascade');
            $table->integer('time_duration')->default(0); // Duration in hours/minutes?
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('vat', 5, 2)->default(0);
            $table->timestamps();
        });

        // 5. Car Parking Bookings
        Schema::create('cp_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('booking_id')->nullable(); // Link to main hotel booking
            $table->foreignId('setting_id')->nullable()->constrained('cp_settings')->onDelete('set null');
            $table->foreignId('zone_id')->nullable()->constrained('cp_zones')->onDelete('set null');
            $table->foreignId('vehicle_type_id')->nullable()->constrained('cp_vehicle_types')->onDelete('set null');
            $table->string('slot_ids')->nullable(); // Comma separated slot IDs
            $table->decimal('total_price', 10, 2)->default(0);
            $table->dateTime('check_in')->nullable();
            $table->dateTime('check_out')->nullable();
            $table->integer('status')->default(0)->comment('0=free,1=booked,2=cancelled');
            $table->integer('payment_status')->default(0)->comment('0=unpaid,1=paid');
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cp_bookings');
        Schema::dropIfExists('cp_settings');
        Schema::dropIfExists('cp_vehicle_types');
        Schema::dropIfExists('cp_slots');
        Schema::dropIfExists('cp_zones');
    }
};
