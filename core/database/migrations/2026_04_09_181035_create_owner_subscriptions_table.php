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
        Schema::create('owner_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('owner_id');
            $table->unsignedBigInteger('business_plan_id');
            $table->string('mode')->comment('hotel, restaurant, bar, banquet, resort');
            $table->integer('outlets')->default(1);
            $table->decimal('price', 18, 8)->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1: active, 0: inactive/expired');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owner_subscriptions');
    }
};
