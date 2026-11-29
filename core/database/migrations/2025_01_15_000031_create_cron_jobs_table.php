<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `cron_jobs`.
 *
 * CronController runs jobs by alias/next_run/is_running and reads action as an array (model casts action to array) plus schedule->interval; CronConfigurationController stores name, alias, next_run, cron_schedule_id, url, is_default; the 2025_11_23 digest migration inserts alias owner_daily_digest with cron_schedule_id, is_default, is_running, action, next_run, last_run.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cron_jobs')) {
            return;
        }

        Schema::create('cron_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('alias')->nullable();
            $table->unsignedBigInteger('cron_schedule_id')->nullable();
            $table->string('url')->nullable();
            $table->text('action')->nullable();
            $table->tinyInteger('is_default')->default(0);
            $table->tinyInteger('is_running')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('next_run')->nullable();
            $table->timestamp('last_run')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cron_jobs');
    }
};
