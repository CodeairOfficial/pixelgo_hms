<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Sprint 4 — India compliance baseline schema.
 *
 * Three additions:
 *
 * 1. hotel_settings — flag whether the hotel qualifies as "specified
 *    premises" under the 2025 GST notification (was the AC/non-AC distinction;
 *    now determined by whether prior FY accommodation supply exceeded
 *    ₹7,500/night for any unit). Plus the printable FSSAI and liquor licence
 *    fields that every Indian F&B/bar bill must carry.
 *
 * 2. guests — nationality + visa info so the front desk can capture Form C
 *    data at booking time for foreign guests. The Bureau of Immigration
 *    online portal is the actual destination, but storing the captured
 *    data is the prerequisite.
 *
 * 3. general_settings — opt-in `gst_calculation_mode` so vendors can flip
 *    between the legacy flat tax_percentage (default) and the new tiered
 *    GST per the specified-premises test. Default 'legacy' keeps existing
 *    deployments untouched.
 *
 * All columns are nullable / defaulted — backfill is a no-op.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hotel_settings')) {
            Schema::table('hotel_settings', function (Blueprint $t) {
                if (!Schema::hasColumn('hotel_settings', 'is_specified_premises')) {
                    $t->boolean('is_specified_premises')->default(false)
                        ->comment('GST notification 2025 — true if prior-FY accommodation supply exceeded ₹7,500/night for any unit');
                }
                if (!Schema::hasColumn('hotel_settings', 'fssai_licence_number')) {
                    $t->string('fssai_licence_number', 32)->nullable()
                        ->comment('Printed on every F&B bill — FSSAI requirement');
                }
                if (!Schema::hasColumn('hotel_settings', 'liquor_licence_number')) {
                    $t->string('liquor_licence_number', 64)->nullable()
                        ->comment('State-issued; printed on every bar bill');
                }
                if (!Schema::hasColumn('hotel_settings', 'liquor_permit_holder')) {
                    $t->string('liquor_permit_holder', 191)->nullable()
                        ->comment('Permit-holder name printed on bar bills');
                }
            });
        }

        if (Schema::hasTable('guests')) {
            Schema::table('guests', function (Blueprint $t) {
                if (!Schema::hasColumn('guests', 'nationality')) {
                    $t->string('nationality', 64)->nullable()
                        ->comment('ISO country code or full name. Used to gate Form C capture.');
                }
                if (!Schema::hasColumn('guests', 'visa_number')) {
                    $t->string('visa_number', 64)->nullable();
                }
                if (!Schema::hasColumn('guests', 'visa_type')) {
                    $t->string('visa_type', 32)->nullable();
                }
                if (!Schema::hasColumn('guests', 'arrival_at')) {
                    $t->date('arrival_at')->nullable();
                }
                if (!Schema::hasColumn('guests', 'departure_at')) {
                    $t->date('departure_at')->nullable();
                }
                if (!Schema::hasColumn('guests', 'form_c_submitted_at')) {
                    $t->timestamp('form_c_submitted_at')->nullable()
                        ->comment('Set when the vendor confirms Form C upload to Bureau of Immigration');
                }
            });
        }

        // general_settings is a singleton table — be careful.
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $t) {
                if (!Schema::hasColumn('general_settings', 'gst_calculation_mode')) {
                    $t->string('gst_calculation_mode', 32)->default('legacy')
                        ->comment('legacy | gst_tiered (India 2025 specified-premises tiering)');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hotel_settings')) {
            Schema::table('hotel_settings', function (Blueprint $t) {
                foreach (['is_specified_premises', 'fssai_licence_number', 'liquor_licence_number', 'liquor_permit_holder'] as $c) {
                    if (Schema::hasColumn('hotel_settings', $c)) {
                        $t->dropColumn($c);
                    }
                }
            });
        }
        if (Schema::hasTable('guests')) {
            Schema::table('guests', function (Blueprint $t) {
                foreach (['nationality', 'visa_number', 'visa_type', 'arrival_at', 'departure_at', 'form_c_submitted_at'] as $c) {
                    if (Schema::hasColumn('guests', $c)) {
                        $t->dropColumn($c);
                    }
                }
            });
        }
        if (Schema::hasTable('general_settings') && Schema::hasColumn('general_settings', 'gst_calculation_mode')) {
            Schema::table('general_settings', function (Blueprint $t) {
                $t->dropColumn('gst_calculation_mode');
            });
        }
    }
};
