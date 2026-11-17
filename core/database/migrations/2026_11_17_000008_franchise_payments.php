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

        // Per-column guards: outlet_id already exists on some
        // databases (added by an earlier migration), so one shared
        // guard would silently skip the other columns.
        Schema::table('razorpay_transfers', function (Blueprint $table) {
            if (!Schema::hasColumn('razorpay_transfers', 'outlet_id')) {
                $table->unsignedBigInteger('outlet_id')->nullable()->after('owner_id')->index();
            }
            if (!Schema::hasColumn('razorpay_transfers', 'franchise_agreement_id')) {
                $table->unsignedBigInteger('franchise_agreement_id')->nullable()->after('outlet_id')->index();
            }
            if (!Schema::hasColumn('razorpay_transfers', 'transfer_role')) {
                $table->string('transfer_role')->nullable()->after('franchise_agreement_id');
            }
            if (!Schema::hasColumn('razorpay_transfers', 'razorpay_account_id')) {
                $table->string('razorpay_account_id')->nullable()->after('transfer_role');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'outlet_id')) {
                $table->unsignedBigInteger('outlet_id')->nullable()->after('hotel_id')->index();
            }
            if (!Schema::hasColumn('bookings', 'franchise_agreement_id')) {
                $table->unsignedBigInteger('franchise_agreement_id')->nullable()->after('outlet_id')->index();
            }
            if (!Schema::hasColumn('bookings', 'payment_settlement_snapshot')) {
                $table->json('payment_settlement_snapshot')->nullable()->after('franchise_agreement_id');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('franchise_agreements');

        // Drop one column at a time, guarded: on databases where
        // bookings.outlet_id pre-existed, up() added only the other
        // two columns, so a bulk drop would fail on the missing one.
        // bookings.outlet_id is never dropped here: it pre-exists on
        // some databases (with a foreign key) and this migration did
        // not create it there.
        foreach (['franchise_agreement_id', 'transfer_role', 'razorpay_account_id'] as $column) {
            if (Schema::hasColumn('razorpay_transfers', $column)) {
                Schema::table('razorpay_transfers', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
        // outlet_id columns are never dropped here: bookings.outlet_id
        // pre-exists on some databases (with a foreign key) and this
        // migration did not create it there; leaving the transfer one
        // in place on rollback is harmless.

        foreach (['franchise_agreement_id', 'payment_settlement_snapshot'] as $column) {
            if (Schema::hasColumn('bookings', $column)) {
                Schema::table('bookings', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
