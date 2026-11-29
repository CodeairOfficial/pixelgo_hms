<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 3: a genuinely failed Razorpay payout (status failed,
     * payout_id set) cannot be re-paid under the same idempotency key
     * — Razorpay replays the original. The retry is a NEW
     * vendor_payouts row for the same transfer (retry_of links it),
     * so the unique constraint on razorpay_transfer_id must go;
     * "one active row per transfer" is enforced in code
     * (VendorPayout::activeForTransfer, checked by the trigger and
     * the retry path) instead of by the DB.
     */
    public function up(): void
    {
        Schema::table('vendor_payouts', function (Blueprint $table) {
            $table->dropUnique('vendor_payouts_razorpay_transfer_id_unique');
            $table->index('razorpay_transfer_id');
            $table->unsignedBigInteger('retry_of')->nullable()->after('razorpay_transfer_id')
                ->comment('The failed vendor_payouts row this row retries; null for first attempts');
            $table->index('retry_of');
        });
    }

    public function down(): void
    {
        Schema::table('vendor_payouts', function (Blueprint $table) {
            $table->dropIndex('vendor_payouts_retry_of_index');
            $table->dropColumn('retry_of');
            $table->dropIndex('vendor_payouts_razorpay_transfer_id_index');
            $table->unique('razorpay_transfer_id');
        });
    }
};
