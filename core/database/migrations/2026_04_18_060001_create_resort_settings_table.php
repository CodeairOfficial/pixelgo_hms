<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create resort_settings table for resort-specific configuration per outlet.
     * Parallel to hotel_settings but with resort-specific fields.
     */
    public function up(): void
    {
        Schema::create('resort_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id')->comment('FK to hotels table (outlet)');
            $table->string('resort_name');
            $table->text('description')->nullable();
            $table->string('resort_type')->default('mixed')
                  ->comment('day_outing_only, overnight_only, mixed');
            $table->time('day_outing_start')->nullable()->default('09:00:00');
            $table->time('day_outing_end')->nullable()->default('18:00:00');
            $table->time('overnight_checkin_time')->nullable()->default('14:00:00');
            $table->time('overnight_checkout_time')->nullable()->default('11:00:00');
            $table->string('tax_name')->nullable()->default('GST');
            $table->string('gstin')->nullable();
            $table->decimal('tax_percentage', 8, 2)->default(18.00);
            $table->string('cancellation_policy')->nullable();
            $table->integer('cancellation_hours_before')->default(24);
            $table->decimal('cancellation_fee_percentage', 8, 2)->default(0);
            $table->boolean('auto_confirm_bookings')->default(false);
            $table->boolean('razorpay_enabled')->default(true);
            $table->boolean('cash_enabled')->default(true);
            $table->json('amenities')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();

            $table->index(['owner_id', 'hotel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resort_settings');
    }
};
