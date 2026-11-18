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
        // 1. Vehicle Details
        Schema::create('tf_vehicle_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('vehicle_number', 100);
            $table->string('vehicle_type', 100);
            $table->string('fuel_type', 50)->nullable();
            $table->string('seat_capacity', 50)->nullable();
            $table->timestamps();
        });

        // 2. Flight Details
        Schema::create('tf_flight_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('flight_num', 100);
            $table->string('airline_name', 100)->nullable();
            $table->dateTime('departure')->nullable();
            $table->dateTime('arrival')->nullable();
            $table->string('fly_from', 100)->nullable();
            $table->string('fly_to', 100)->nullable();
            $table->timestamps();
        });

        // 3. Vehicle Bookings
        Schema::create('tf_vehicle_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('customer_id'); // Link to Guest
            $table->unsignedBigInteger('vehicle_id'); // Link to tf_vehicle_details
            $table->unsignedBigInteger('flight_id')->nullable(); // Link to tf_flight_details
            $table->string('transportation_type', 50)->nullable(); // Pickup, Drop, Sightseeing
            $table->dateTime('transportation_time')->nullable();
            $table->string('driver_id', 50)->nullable(); // Could be Staff ID or Driver Name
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
        Schema::dropIfExists('tf_vehicle_bookings');
        Schema::dropIfExists('tf_flight_details');
        Schema::dropIfExists('tf_vehicle_details');
    }
};
