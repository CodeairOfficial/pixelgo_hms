<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('restaurant_item_variants')) {
            return;
        }
        Schema::create('restaurant_item_variants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id');
            $table->string('name');
            $table->decimal('price', 28, 8)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['item_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_item_variants');
    }
};