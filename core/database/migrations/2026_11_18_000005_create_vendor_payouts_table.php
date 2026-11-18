<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * RazorpayX vendor payouts (Phase 2b): one row per recipient per
     * confirmed payment. Separate from the Route-shaped
     * razorpay_transfers table (different id space pout_ vs trf_,
     * different lifecycle) — linked via razorpay_transfer_id, one
     * payout row per transfer row.
     */
    public function up(): void
    {
        Schema::create('vendor_payouts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('razorpay_transfer_id')->nullable()->unique()
                ->comment('The RazorpayTransfer row this settles (checkout-time split source)');
            $table->integer('booking_id')->default(0);
            $table->string('entity_type')->default('booking')
                ->comment('booking, resort_booking, restaurant_order, bar_order, event_booking');
            $table->integer('owner_id')->comment('Vendor / franchisee / brand recipient');
            $table->string('transfer_role')->default('vendor')
                ->comment('vendor, franchisee, brand, outlet_owner');
            $table->decimal('amount', 28, 8)->default(0)->comment('Vendor share, rupees');
            $table->decimal('platform_fee_retained', 28, 8)->default(0);
            $table->string('currency')->default('INR');
            $table->string('mode')->default('IMPS')->comment('IMPS, NEFT, UPI');
            $table->string('purpose')->default('vendor bill');
            $table->string('status')->default('pending')
                ->comment('pending, queued, processing, processed, reversed, failed, cancelled, send_failed, manual_review');
            $table->string('payout_id')->nullable()->unique()->comment('Razorpay pout_…');
            $table->string('fund_account_id')->nullable()->comment('Razorpay fa_… snapshot at send time');
            $table->string('contact_id')->nullable()->comment('Razorpay cont_…');
            $table->string('reference_id')->unique()
                ->comment('vp_<id>; sent as Razorpay reference_id and X-Payout-Idempotency key');
            $table->string('utr')->nullable();
            $table->integer('fees')->nullable()->comment('Paise, from Razorpay once processing');
            $table->integer('tax')->nullable()->comment('Paise, from Razorpay once processing');
            $table->json('status_details')->nullable()->comment('Razorpay status_details verbatim');
            $table->text('last_error')->nullable();
            $table->integer('attempts')->default(0);
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->string('payment_id')->nullable()->comment('Razorpay pay_… of the captured payment');
            $table->timestamps();

            $table->index(['owner_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_payouts');
    }
};
