<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Enhance resort_bookings table with full lifecycle columns.
     * Adds payment tracking, guest walk-in support, status transitions,
     * and Razorpay integration fields.
     */
    public function up(): void
    {
        Schema::table('resort_bookings', function (Blueprint $table) {
            // ->change() needs doctrine/dbal, which is not installed.
            // Make user_id nullable with a raw MODIFY, only if it is
            // still NOT NULL.
            $nullable = DB::selectOne("SELECT IS_NULLABLE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'resort_bookings' AND COLUMN_NAME = 'user_id'");
            if ($nullable && $nullable->IS_NULLABLE === 'NO') {
                DB::statement("ALTER TABLE `resort_bookings` MODIFY `user_id` bigint(20) UNSIGNED NULL");
            }

            // Checkout date for overnight packages
            if (!Schema::hasColumn('resort_bookings', 'checkout_date')) {
                $table->date('checkout_date')->nullable()->after('date')
                      ->comment('For overnight packages');
            }

            // Payment tracking
            if (!Schema::hasColumn('resort_bookings', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('paid_amount')
                      ->comment('razorpay, cash, bank_transfer');
            }
            if (!Schema::hasColumn('resort_bookings', 'payment_status')) {
                $table->string('payment_status')->default('unpaid')->after('payment_method')
                      ->comment('unpaid, partial, paid');
            }

            // Lifecycle timestamps
            if (!Schema::hasColumn('resort_bookings', 'arrived_at')) {
                $table->timestamp('arrived_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('resort_bookings', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('arrived_at');
            }

            // Notes & cancellation
            if (!Schema::hasColumn('resort_bookings', 'notes')) {
                $table->text('notes')->nullable()->after('completed_at');
            }
            if (!Schema::hasColumn('resort_bookings', 'cancellation_reason')) {
                $table->text('cancellation_reason')->nullable()->after('notes');
            }

            // Walk-in guest details
            if (!Schema::hasColumn('resort_bookings', 'guest_name')) {
                $table->string('guest_name')->nullable()->after('cancellation_reason')
                      ->comment('Walk-in guest name');
            }
            if (!Schema::hasColumn('resort_bookings', 'guest_phone')) {
                $table->string('guest_phone')->nullable()->after('guest_name');
            }
            if (!Schema::hasColumn('resort_bookings', 'guest_email')) {
                $table->string('guest_email')->nullable()->after('guest_phone');
            }

            // Staff tracking
            if (!Schema::hasColumn('resort_bookings', 'confirmed_by')) {
                $table->unsignedBigInteger('confirmed_by')->nullable()->after('guest_email');
            }

            // Razorpay integration
            if (!Schema::hasColumn('resort_bookings', 'razorpay_order_id')) {
                $table->string('razorpay_order_id')->nullable()->after('confirmed_by');
            }
            if (!Schema::hasColumn('resort_bookings', 'razorpay_payment_id')) {
                $table->string('razorpay_payment_id')->nullable()->after('razorpay_order_id');
            }

            // Booking source
            if (!Schema::hasColumn('resort_bookings', 'source')) {
                $table->string('source')->default('dashboard')->after('razorpay_payment_id')
                      ->comment('dashboard, guest_app, website');
            }
        });
    }

    public function down(): void
    {
        Schema::table('resort_bookings', function (Blueprint $table) {
            $columns = [
                'checkout_date', 'payment_method', 'payment_status',
                'arrived_at', 'completed_at', 'notes', 'cancellation_reason',
                'guest_name', 'guest_phone', 'guest_email',
                'confirmed_by', 'razorpay_order_id', 'razorpay_payment_id', 'source'
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn('resort_bookings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
