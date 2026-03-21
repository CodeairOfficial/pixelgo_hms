<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('parking_zones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('name');
            $table->string('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('parking_slots', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('parking_zone_id');
            $table->string('slot_number');
            $table->string('vehicle_type')->comment('car, bike, bus, etc.');
            $table->tinyInteger('status')->default(1);
            $table->boolean('is_occupied')->default(0);
            $table->timestamps();
        });

        Schema::create('parking_vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('parking_slot_id');
            $table->string('vehicle_number');
            $table->string('driver_name')->nullable();
            $table->string('driver_mobile')->nullable();
            $table->dateTime('entry_time');
            $table->dateTime('exit_time')->nullable();
            $table->decimal('fee', 28, 8)->default(0);
            $table->tinyInteger('status')->default(1)->comment('1: Parked, 0: Exited');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('parking_vehicles');
        Schema::dropIfExists('parking_slots');
        Schema::dropIfExists('parking_zones');
    }
};
