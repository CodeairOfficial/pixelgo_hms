<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->enum('mode', ['dine_in','takeaway','room_delivery']);
            $table->unsignedBigInteger('table_id')->nullable();
            $table->enum('status', ['open','in_kitchen','served','billed','paid'])->default('open');
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->string('room_no_snapshot')->nullable();
            $table->string('guest_name_snapshot')->nullable();
            $table->decimal('subtotal', 28, 8)->default(0);
            $table->decimal('tax_total', 28, 8)->default(0);
            $table->decimal('discount_total', 28, 8)->default(0);
            $table->decimal('grand_total', 28, 8)->default(0);
            $table->decimal('paid_amount', 28, 8)->default(0);
            $table->string('payment_method', 20)->nullable();
            $table->boolean('charge_to_room')->default(false);
            $table->timestamps();
            $table->index(['vendor_id', 'status']);
            $table->index(['mode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_orders');
    }
};