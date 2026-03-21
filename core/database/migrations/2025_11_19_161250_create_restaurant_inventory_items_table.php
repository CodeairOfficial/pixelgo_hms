<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_inventory_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->string('name');
            $table->string('unit', 20)->nullable();
            $table->decimal('opening_qty', 28, 8)->default(0);
            $table->decimal('current_qty', 28, 8)->default(0);
            $table->decimal('cost_price', 28, 8)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('vendor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_inventory_items');
    }
};