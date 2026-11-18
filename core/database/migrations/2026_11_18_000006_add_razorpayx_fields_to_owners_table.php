<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * RazorpayX recipient ids on owners (Phase 2b). Bank details stay
     * the source (bank_account_number / bank_ifsc); only the cont_/fa_
     * ids are stored after creation. Fund accounts are immutable — a
     * bank-detail change creates a NEW fa_… and this column is updated
     * to it. upi_id already exists (2026_07_13 migration), guarded.
     */
    public function up(): void
    {
        Schema::table('owners', function (Blueprint $table) {
            if (!Schema::hasColumn('owners', 'razorpay_contact_id')) {
                $table->string('razorpay_contact_id')->nullable()->after('razorpay_account_id');
            }
            if (!Schema::hasColumn('owners', 'razorpay_fund_account_id')) {
                $table->string('razorpay_fund_account_id')->nullable()->after('razorpay_contact_id');
            }
            if (!Schema::hasColumn('owners', 'upi_id')) {
                $table->string('upi_id')->nullable()->after('bank_ifsc');
            }
        });
    }

    public function down(): void
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->dropColumn(['razorpay_contact_id', 'razorpay_fund_account_id']);
        });
    }
};
