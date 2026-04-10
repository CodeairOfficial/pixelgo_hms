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
        Schema::create('business_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mode')->comment('hotel, restaurant, bar, banquet, resort');
            $table->decimal('base_price', 18, 8)->default(0);
            $table->decimal('additional_outlet_price', 18, 8)->default(0);
            $table->string('billing_cycle')->default('monthly')->comment('monthly, yearly');
            $table->text('features')->nullable()->comment('JSON array of features');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_plans');
    }
};
