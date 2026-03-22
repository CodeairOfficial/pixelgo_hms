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
        Schema::create('event_booking_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_booking_id')->nullable();
            $table->unsignedBigInteger('item_id')->nullable();
            $table->string('item_type')->nullable(); // 'pos_item', 'bar_item', 'custom'
            $table->string('name')->nullable();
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
        Schema::dropIfExists('event_booking_items');
    }
};
