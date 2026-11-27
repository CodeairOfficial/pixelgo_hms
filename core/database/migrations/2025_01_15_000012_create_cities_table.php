<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `cities`.
 *
 * No migration in the repo ever created this table, yet the City model,
 * HotelSetting (city_id) and the admin city form all use it, and the
 * 2025_09_06_235515 migration adds Google Maps columns to it. Columns
 * are taken from the City model / Admin/CityController (country_id,
 * name, image, is_popular). latitude/longitude/formatted_address are
 * NOT created here: the 2025_09_06 migration adds them.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cities')) {
            return;
        }

        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('country_id');
            $table->string('name');
            $table->string('image')->nullable();
            $table->tinyInteger('is_popular')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
