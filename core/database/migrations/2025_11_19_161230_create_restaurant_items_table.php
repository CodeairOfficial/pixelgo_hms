<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->foreignId('group_id')->constrained('restaurant_groups')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('restaurant_categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 28, 8)->default(0);
            $table->unsignedBigInteger('primary_inventory_item_id')->nullable();
            $table->decimal('consumption_qty_per_unit', 28, 8)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['vendor_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_items');
    }
};