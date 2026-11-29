<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('razorpay_webhook_events')) {
            Schema::create('razorpay_webhook_events', function (Blueprint $table) {
                $table->id();
                $table->string('event_id', 191)->unique();
                $table->string('event_type', 100)->index();
                $table->string('payment_id', 191)->nullable()->index();
                $table->string('order_id', 191)->nullable()->index();
                $table->string('payload_hash', 64);
                $table->string('status', 32)->default('processing');
                $table->timestamp('processed_at')->nullable();
                $table->text('error_message')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('razorpay_payment_orders')) {
            Schema::create('razorpay_payment_orders', function (Blueprint $table) {
                $table->id();
                $table->string('razorpay_order_id', 191)->unique();
                $table->string('razorpay_payment_id', 191)->nullable()->unique();
                $table->string('payable_type', 120);
                $table->unsignedBigInteger('payable_id');
                $table->unsignedBigInteger('owner_id')->default(0)->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->decimal('expected_amount', 18, 2);
                $table->decimal('captured_amount', 18, 2)->default(0);
                $table->string('currency', 10)->default('INR');
                $table->string('status', 32)->default('created')->index();
                $table->timestamps();

                $table->index(['payable_type', 'payable_id'], 'rzp_orders_payable_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('razorpay_payment_orders');
        Schema::dropIfExists('razorpay_webhook_events');
    }
};
