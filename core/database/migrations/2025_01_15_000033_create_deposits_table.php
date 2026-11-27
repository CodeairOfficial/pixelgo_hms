<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `deposits`.
 *
 * Gateway PaymentController/BookingPaymentController and every gateway ProcessController write/read user_id, owner_id, booking_id, method_code, method_currency, amount, charge, rate, final_amount, btc_amount, btc_wallet (holds the Razorpay order id), trx, pay_for_month, detail (object cast), success_url, failed_url, status; Admin DepositController writes admin_feedback. final_amo is also included because DemoDataSeeder inserts it.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('deposits')) {
            return;
        }

        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->default(0);
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('booking_id')->default(0);
            $table->integer('method_code')->default(0);
            $table->string('method_currency')->nullable();
            $table->decimal('amount', 28, 8)->default(0);
            $table->decimal('charge', 28, 8)->default(0);
            $table->decimal('rate', 28, 8)->default(1);
            $table->decimal('final_amount', 28, 8)->default(0);
            $table->decimal('final_amo', 28, 8)->default(0);
            $table->decimal('btc_amount', 28, 8)->default(0);
            $table->string('btc_wallet')->nullable();
            $table->string('trx')->nullable();
            $table->integer('pay_for_month')->default(0);
            $table->text('detail')->nullable();
            $table->text('admin_feedback')->nullable();
            $table->string('success_url')->nullable();
            $table->string('failed_url')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
