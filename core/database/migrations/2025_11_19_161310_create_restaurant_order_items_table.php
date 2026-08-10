<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('restaurant_order_items')) {
            return;
        }
        Schema::create('restaurant_order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->integer('qty');
            $table->decimal('price', 28, 8)->default(0);
            $table->decimal('total', 28, 8)->default(0);
            $table->decimal('inventory_consumption_qty', 28, 8)->nullable();
            $table->timestamps();
            $table->index(['order_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_order_items');
    }
};