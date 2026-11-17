<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 4 (franchise, per-outlet separate owner with brand commission
 * share) + Phase 1 settlement snapshot.
 *
 * - franchise_agreements: brand owner -> franchisee owner -> outlet,
 *   with the commission share. The franchisee is a top-level Owner
 *   (parent_id 0), never a staff sub-account.
 * - razorpay_transfers gains outlet_id / franchise_agreement_id /
 *   transfer_role / razorpay_account_id so each transfer item is
 *   provable per outlet and per side (franchisee vs brand), and the
 *   account it was created against is stored, never re-read live.
 * - bookings gains outlet_id / franchise_agreement_id /
 *   payment_settlement_snapshot: the resolved linked accounts stored
 *   at creation, so a mid-day bank or agreement change never reroutes
 *   in-flight bookings.
 * Additive only; no live database is touched by authoring this file.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('franchise_agreements')) {
            Schema::create('franchise_agreements', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('brand_owner_id')->index();
                $table->unsignedBigInteger('franchisee_owner_id')->index();
                $table->unsignedBigInteger('outlet_id')->index();
                $table->string('commission_type')->default('percentage');
                $table->decimal('commission_value', 10, 2)->default(10.00);
                $table->date('starts_on')->nullable();
                $table->date('ends_on')->nullable();
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('razorpay_transfers', 'outlet_id')) {
            Schema::table('razorpay_transfers', function (Blueprint $table) {
                $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id')->index();
                $table->unsignedBigInteger('franchise_agreement_id')->nullable()->after('outlet_id')->index();
                $table->string('transfer_role')->nullable()->after('franchise_agreement_id');
                $table->string('razorpay_account_id')->nullable()->after('transfer_role');
            });
        }

        if (!Schema::hasColumn('bookings', 'outlet_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->unsignedBigInteger('outlet_id')->nullable()->after('hotel_id')->index();
                $table->unsignedBigInteger('franchise_agreement_id')->nullable()->after('outlet_id')->index();
                $table->json('payment_settlement_snapshot')->nullable()->after('franchise_agreement_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('franchise_agreements');

        if (Schema::hasColumn('razorpay_transfers', 'outlet_id')) {
            Schema::table('razorpay_transfers', function (Blueprint $table) {
                $table->dropColumn(['outlet_id', 'franchise_agreement_id', 'transfer_role', 'razorpay_account_id']);
            });
        }

        if (Schema::hasColumn('bookings', 'outlet_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn(['outlet_id', 'franchise_agreement_id', 'payment_settlement_snapshot']);
            });
        }
    }
};
