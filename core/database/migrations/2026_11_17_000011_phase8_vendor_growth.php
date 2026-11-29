<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 8 (A5 vendor growth).
 *
 * commission_overrides: per-vendor / per-outlet platform commission,
 * set by the platform admin. The most specific active row wins:
 * outlet override beats vendor override beats the global
 * platform_commission_* settings. Every change is written to
 * audit_logs by the admin controller, so the table itself only
 * needs the current row plus its history (deactivated rows stay).
 *
 * channel_sync_logs: one row per availability push attempt triggered
 * by a marketplace booking change (or a manual sync). The $0 path
 * (no channel manager configured) logs status skipped_ical: the
 * public .ics export stays the source of truth for OTAs.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('commission_overrides')) {
            Schema::create('commission_overrides', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->index();
                $table->unsignedBigInteger('outlet_id')->nullable()->index();
                $table->string('commission_type', 20)->default('percentage');
                $table->decimal('commission_value', 10, 2)->default(10.00);
                $table->date('effective_from')->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by_admin_id')->nullable();
                $table->string('reason')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('channel_sync_logs')) {
            Schema::create('channel_sync_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->index();
                $table->unsignedBigInteger('hotel_id')->nullable()->index();
                $table->unsignedBigInteger('booking_id')->nullable()->index();
                $table->string('event', 60);
                $table->string('provider', 40);
                $table->string('status', 20)->index();
                $table->text('detail')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('channel_sync_logs');
        Schema::dropIfExists('commission_overrides');
    }
};
