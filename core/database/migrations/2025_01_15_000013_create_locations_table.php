<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `locations`.
 *
 * No migration in the repo ever created this table, yet the Location
 * model, HotelSetting (location_id) and the admin location form all use
 * it, and the 2025_09_06_235811 migration adds Google Maps columns to
 * it. Columns are taken from Admin/LocationController (city_id, name,
 * is_popular). latitude/longitude/formatted_address/place_id are NOT
 * created here: the 2025_09_06 migration adds them.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('locations')) {
            return;
        }

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('city_id');
            $table->string('name');
            $table->tinyInteger('is_popular')->default(0);
            $table->timestamps();

            $table->foreign('city_id')->references('id')->on('cities')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
