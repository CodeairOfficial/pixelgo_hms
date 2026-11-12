<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Group 8 (2026-11-12): staff device binding.
//
// The old verify-sim endpoint wrote `sim_hash` and `device_fingerprint`
// onto owners, but neither column exists, so every call 500d — and the
// endpoint accepted anything anyway (fake check). The R&D decision
// (roadmap §5 #11) is: keep DEVICE FINGERPRINT, drop the SIM hash. This
// migration adds only the fingerprint column; no sim_hash column is
// ever created.
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('owners', 'device_fingerprint')) {
            Schema::table('owners', function (Blueprint $table) {
                $table->string('device_fingerprint')->nullable()->after('mobile');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('owners', 'device_fingerprint')) {
            Schema::table('owners', function (Blueprint $table) {
                $table->dropColumn('device_fingerprint');
            });
        }
    }
};
