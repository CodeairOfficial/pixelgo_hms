<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Housekeeping Products (Consumables/Items)
        // Corresponds to tbl_hkitem but with more detail
        Schema::create('hk_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('product_name');
            $table->decimal('price', 10, 2)->default(0); // Cost per unit
            $table->integer('stock_qty')->default(0);
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });

        // 2. Checklist Items (Reusable tasks)
        // Corresponds to tbl_checklist
        Schema::create('hk_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('task_name');
            $table->integer('type')->default(1)->comment('1=housekeeping, 2=laundry');
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });

        // 3. Laundry Orders
        // Corresponds to tbl_laundry and tbl_laundry_payment
        Schema::create('hk_laundry_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('guest_id')->nullable(); // If linked to a guest
            $table->unsignedBigInteger('room_id')->nullable();  // If linked to a room
            $table->string('invoice_no')->nullable();
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('due_amount', 10, 2)->default(0);
            $table->dateTime('order_date')->nullable();
            $table->dateTime('delivery_date')->nullable();
            $table->string('status')->default('pending')->comment('pending, processing, completed, delivered');
            $table->string('payment_status')->default('unpaid')->comment('unpaid, partial, paid');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 4. Laundry Order Items
        Schema::create('hk_laundry_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laundry_order_id')->constrained('hk_laundry_orders')->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained('hk_products')->onDelete('set null'); // Service/Product
            $table->string('item_name')->nullable(); // Snapshot of name
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->timestamps();
        });

        // 5. Task Products Used (Link Housekeeping Task to Products)
        // Extends existing housekeeping_tasks to track product usage
        Schema::create('hk_task_consumables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('housekeeping_task_id'); // No foreign key constraint yet as table exists
            $table->foreignId('product_id')->constrained('hk_products')->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });

        // 6. Task Checklist Status (Track specific checklist items for a task)
        Schema::create('hk_task_checklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('housekeeping_task_id'); // No foreign key constraint yet as table exists
            $table->foreignId('checklist_item_id')->constrained('hk_checklist_items')->onDelete('cascade');
            $table->boolean('is_completed')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hk_task_checklists');
        Schema::dropIfExists('hk_task_consumables');
        Schema::dropIfExists('hk_laundry_order_items');
        Schema::dropIfExists('hk_laundry_orders');
        Schema::dropIfExists('hk_checklist_items');
        Schema::dropIfExists('hk_products');
    }
};
