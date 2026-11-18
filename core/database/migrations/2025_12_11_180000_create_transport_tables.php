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
        Schema::create('transport_drivers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('name');
            $table->string('mobile')->nullable();
            $table->string('license_number')->nullable();
            $table->text('address')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('transport_vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('vehicle_name');
            $table->string('vehicle_number');
            $table->string('vehicle_model')->nullable();
            $table->integer('seating_capacity')->default(4);
            $table->unsignedBigInteger('driver_id')->nullable(); // Default driver
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('transport_bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('booking_id')->nullable(); // Link to room booking
            $table->unsignedBigInteger('guest_id')->nullable();
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->string('pickup_location');
            $table->string('drop_location');
            $table->dateTime('pickup_time');
            $table->decimal('amount', 10, 2)->default(0);
            $table->tinyInteger('status')->default(0)->comment('0: Pending, 1: Completed, 2: Cancelled');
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
        Schema::dropIfExists('transport_bookings');
        Schema::dropIfExists('transport_vehicles');
        Schema::dropIfExists('transport_drivers');
    }
};
