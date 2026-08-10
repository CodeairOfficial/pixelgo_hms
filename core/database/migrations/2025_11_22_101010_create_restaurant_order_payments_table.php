<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_order_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('order_id');
            $table->enum('method', ['cash','upi','card','room']);
            $table->decimal('amount', 28, 8);
            $table->string('reference')->nullable();
            $table->timestamps();
            $table->index(['vendor_id', 'order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_order_payments');
    }
};

