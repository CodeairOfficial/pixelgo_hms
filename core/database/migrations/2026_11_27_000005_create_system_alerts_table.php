<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `system_alerts`.
 *
 * A create migration already exists (2026_04_22_000001) but 2026_05_23_000001 drop_orphan_tables drops the table on every fresh install, so this late base migration recreates it after that drop. Columns are copied from the original create migration and match the SystemAlert model fillable/casts (type, severity, title, message, category, metadata, resolved, resolved_at, resolved_by, acknowledged, acknowledged_at, acknowledged_by, SoftDeletes); DatabaseMonitoringService still uses the model.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('system_alerts')) {
            return;
        }

        Schema::create('system_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('system')->index();
            $table->enum('severity', ['CRITICAL', 'WARNING', 'INFO'])->default('INFO')->index();
            $table->string('title');
            $table->text('message');
            $table->string('category')->default('general')->index();
            $table->json('metadata')->nullable();
            $table->boolean('resolved')->default(false)->index();
            $table->timestamp('resolved_at')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable()->index();
            $table->boolean('acknowledged')->default(false)->index();
            $table->timestamp('acknowledged_at')->nullable();
            $table->unsignedBigInteger('acknowledged_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['resolved', 'severity']);
            $table->index(['type', 'category']);
            $table->index(['created_at', 'severity']);
            $table->index(['acknowledged', 'resolved']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_alerts');
    }
};
