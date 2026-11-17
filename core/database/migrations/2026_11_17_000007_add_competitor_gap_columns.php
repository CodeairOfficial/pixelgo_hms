<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* Competitor stream C1-C14 (2026-11-17). Additive columns only. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('night_audits')) {
            Schema::table('night_audits', function (Blueprint $table) {
                if (!Schema::hasColumn('night_audits', 'folio_posted_total')) {
                    $table->decimal('folio_posted_total', 12, 2)->default(0)->after('total_tax');
                }
                if (!Schema::hasColumn('night_audits', 'variance_amount')) {
                    $table->decimal('variance_amount', 12, 2)->default(0)->after('folio_posted_total');
                }
                if (!Schema::hasColumn('night_audits', 'ota_cleared_total')) {
                    $table->decimal('ota_cleared_total', 12, 2)->default(0)->after('variance_amount');
                }
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (!Schema::hasColumn('bookings', 'reservation_notes')) {
                    $table->text('reservation_notes')->nullable()->after('loyalty_notes');
                }
                if (!Schema::hasColumn('bookings', 'source_channel')) {
                    $table->string('source_channel', 40)->nullable()->after('reservation_notes');
                }
                if (!Schema::hasColumn('bookings', 'ota_balance_cleared_at')) {
                    $table->timestamp('ota_balance_cleared_at')->nullable()->after('source_channel');
                }
            });
        }

        if (Schema::hasTable('guest_frro_compliances')) {
            Schema::table('guest_frro_compliances', function (Blueprint $table) {
                if (!Schema::hasColumn('guest_frro_compliances', 'submission_status')) {
                    $table->string('submission_status', 30)->default('captured')->after('status');
                }
                if (!Schema::hasColumn('guest_frro_compliances', 'deadline_12h_at')) {
                    $table->timestamp('deadline_12h_at')->nullable()->after('submission_status');
                }
                if (!Schema::hasColumn('guest_frro_compliances', 'deadline_24h_at')) {
                    $table->timestamp('deadline_24h_at')->nullable()->after('deadline_12h_at');
                }
                if (!Schema::hasColumn('guest_frro_compliances', 'submitted_at')) {
                    $table->timestamp('submitted_at')->nullable()->after('deadline_24h_at');
                }
                if (!Schema::hasColumn('guest_frro_compliances', 'frro_exported_at')) {
                    $table->timestamp('frro_exported_at')->nullable()->after('submitted_at');
                }
            });
        }
    }

    public function down(): void
    {
        // Additive-only migration: columns are left in place on rollback
        // so historical audit / FRRO data is never destroyed.
    }
};
