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
        Schema::create('resort_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number', 40)->unique();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('resort_package_id');
            $table->date('date');
            $table->integer('total_adults')->default(1);
            $table->integer('total_kids')->default(0);
            $table->decimal('total_amount', 28, 8)->default(0);
            $table->decimal('tax_amount', 28, 8)->default(0);
            $table->decimal('paid_amount', 28, 8)->default(0);
            $table->tinyInteger('status')->default(1)->comment('1=active, 2=completed, 3=cancelled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resort_bookings');
    }
};
