<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('restaurant_purchases')) {
            Schema::create('restaurant_purchases', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('vendor_id');
                $table->string('supplier_name');
                $table->string('supplier_invoice_no')->nullable();
                $table->decimal('total_cost', 18, 2)->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->index(['vendor_id']);
            });
        }
        if (!Schema::hasTable('restaurant_purchase_items')) {
            Schema::create('restaurant_purchase_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('purchase_id');
                $table->unsignedBigInteger('inventory_item_id');
                $table->decimal('qty', 28, 8);
                $table->decimal('unit_cost', 18, 4)->default(0);
                $table->decimal('total_cost', 18, 2)->default(0);
                $table->timestamps();
                $table->index(['purchase_id']);
            });
        }
    }

    public function down(): void
    {
    }
};

