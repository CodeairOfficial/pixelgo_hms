<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Settlement snapshot columns for resort bookings, matching the ones
 * the franchise migration added to hotel bookings: the resolved
 * outlet, agreement and transfer accounts/roles stored at order
 * creation, so a mid-day bank or agreement change never reroutes
 * in-flight resort bookings. resort_bookings already has outlet_id
 * (2026-04-22 migration); only the two missing columns are added.
 * Additive only; no live database is touched by authoring this file.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resort_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('resort_bookings', 'franchise_agreement_id')) {
                $table->unsignedBigInteger('franchise_agreement_id')->nullable()->index();
            }
            if (!Schema::hasColumn('resort_bookings', 'payment_settlement_snapshot')) {
                $table->json('payment_settlement_snapshot')->nullable();
            }
        });
    }

    public function down(): void
    {
        foreach (['franchise_agreement_id', 'payment_settlement_snapshot'] as $column) {
            if (Schema::hasColumn('resort_bookings', $column)) {
                Schema::table('resort_bookings', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
