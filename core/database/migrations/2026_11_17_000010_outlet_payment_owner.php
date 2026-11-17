<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-outlet payment setup: an outlet may link its own payment owner
 * (a top-level Owner with its own Razorpay linked account, bank, KYC
 * and UPI), so that outlet's orders settle only to that owner, with no
 * brand commission transfer. When the link is empty, settlement uses
 * the existing vendor default and nothing changes.
 *
 * Additive only; no live database is touched by authoring this file.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('business_outlets', function (Blueprint $table) {
            if (!Schema::hasColumn('business_outlets', 'payment_owner_id')) {
                $table->unsignedBigInteger('payment_owner_id')->nullable()->after('owner_id')->index();
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('business_outlets', 'payment_owner_id')) {
            Schema::table('business_outlets', function (Blueprint $table) {
                $table->dropColumn('payment_owner_id');
            });
        }
    }
};
