<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `cron_schedules`.
 *
 * CronConfigurationController stores name, interval, status; CronSchedule model casts interval to integer and uses GlobalStatus; the digest migration inserts interval 86400 with status 1.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cron_schedules')) {
            return;
        }

        Schema::create('cron_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->integer('interval')->default(60);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cron_schedules');
    }
};
