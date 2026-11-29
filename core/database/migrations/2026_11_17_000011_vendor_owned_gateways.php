<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 5 (vendor-owned gateway).
 *
 * - owner_payment_gateways gains test_status / tested_at: the result of
 *   the last live key check (ok / failed / not_tested), so a typo key is
 *   caught at save time instead of at a guest checkout. Credentials
 *   changing resets the test result: the old "ok" must not survive a
 *   key edit.
 * - payment_logs gains owner_payment_gateway_id: which vendor gateway
 *   row a booking payment went through, so verify, refund and webhook
 *   paths can pick the vendor keys (not the platform keys) for that
 *   payment. Null means the platform gateway (Option 3) handled it.
 * Additive only; no live database is touched by authoring this file.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('owner_payment_gateways', function (Blueprint $table) {
            if (!Schema::hasColumn('owner_payment_gateways', 'test_status')) {
                $table->string('test_status')->nullable()->after('is_active');
            }
            if (!Schema::hasColumn('owner_payment_gateways', 'tested_at')) {
                $table->timestamp('tested_at')->nullable()->after('test_status');
            }
        });

        Schema::table('payment_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_logs', 'owner_payment_gateway_id')) {
                $table->unsignedBigInteger('owner_payment_gateway_id')->nullable()->after('gateway_name')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('owner_payment_gateways', function (Blueprint $table) {
            if (Schema::hasColumn('owner_payment_gateways', 'test_status')) {
                $table->dropColumn('test_status');
            }
            if (Schema::hasColumn('owner_payment_gateways', 'tested_at')) {
                $table->dropColumn('tested_at');
            }
        });

        Schema::table('payment_logs', function (Blueprint $table) {
            if (Schema::hasColumn('payment_logs', 'owner_payment_gateway_id')) {
                $table->dropColumn('owner_payment_gateway_id');
            }
        });
    }
};
