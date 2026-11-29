<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `hotel_settings`.
 *
 * No migration in the repo ever created this table, yet the HotelSetting
 * model and 18 later migrations alter it. Live must have had it created
 * outside migrations. Columns are taken from the HotelSetting model
 * fillable plus the fields the controllers actually assign (owner_id,
 * hotel_name, star_rating).
 *
 * Columns NOT created here because a later migration adds them:
 * gstin, room_extension_time_limit (both unguarded adds), hotel_id
 * (2025_11_23_141500, guarded), theme_template_id,
 * kyc_required_for_booking, landing_page_enabled, guest_site_enabled,
 * guest_restaurant_enabled, google_place_id, outlet_id, and the India
 * compliance / GST-engine fields (all guarded adds).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hotel_settings')) {
            return;
        }

        Schema::create('hotel_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->string('name')->nullable();
            $table->string('hotel_name')->nullable();
            $table->integer('star_rating')->default(0);
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('hotel_address')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
            $table->string('tax_name')->nullable();
            $table->decimal('tax_percentage', 5, 2)->nullable();
            $table->time('checkin_time')->nullable();
            $table->time('checkout_time')->nullable();
            $table->integer('upcoming_checkin_days')->nullable();
            $table->integer('upcoming_checkout_days')->nullable();
            $table->decimal('confirmation_amount_percentage', 5, 2)->nullable();
            $table->text('description')->nullable();
            $table->json('keywords')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->string('image')->nullable();
            $table->string('state_code', 10)->nullable();
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');
            $table->foreign('city_id')->references('id')->on('cities')->onDelete('set null');
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_settings');
    }
};
