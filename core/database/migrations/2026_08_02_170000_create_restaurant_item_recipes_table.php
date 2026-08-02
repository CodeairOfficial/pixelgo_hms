<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('restaurant_item_recipes')) {
            Schema::create('restaurant_item_recipes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('item_id')->constrained('restaurant_items')->onDelete('cascade');
                $table->foreignId('inventory_item_id')->constrained('restaurant_inventory_items')->onDelete('cascade');
                $table->decimal('consumption_qty', 28, 8)->default(0);
                $table->timestamps();
                $table->index(['item_id', 'inventory_item_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_item_recipes');
    }
};
