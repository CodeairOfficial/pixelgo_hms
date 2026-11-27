<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `cron_job_logs`.
 *
 * CronController writes cron_job_id, start_at, end_at, duration, error per run; CronConfigurationController lists/deletes logs by cron_job_id and clears error.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cron_job_logs')) {
            return;
        }

        Schema::create('cron_job_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cron_job_id')->default(0);
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->integer('duration')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cron_job_logs');
    }
};
