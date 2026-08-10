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
        Schema::create('resort_booking_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('resort_booking_id');
            $table->unsignedBigInteger('resort_activity_id');
            $table->integer('qty')->default(1);
            $table->decimal('unit_price', 28, 8)->default(0);
            $table->decimal('total_price', 28, 8)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resort_booking_activities');
    }
};
