<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_restaurant_charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('booking_id');
            $table->string('room_no_snapshot')->nullable();
            $table->string('guest_name_snapshot')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->decimal('amount', 28, 8)->default(0);
            $table->string('description')->nullable();
            $table->timestamps();
            $table->index(['vendor_id', 'booking_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_restaurant_charges');
    }
};