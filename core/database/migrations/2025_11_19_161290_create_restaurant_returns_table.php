<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_returns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->foreignId('inventory_item_id')->constrained('restaurant_inventory_items')->onDelete('cascade');
            $table->enum('type', ['in','out']);
            $table->decimal('qty', 28, 8);
            $table->string('reason')->nullable();
            $table->timestamps();
            $table->index(['vendor_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_returns');
    }
};