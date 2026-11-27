<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `update_logs`.
 *
 * Admin SystemController writes version + update_log (object cast on the model) after applying an update package, and systemUpdateLog lists them.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('update_logs')) {
            return;
        }

        Schema::create('update_logs', function (Blueprint $table) {
            $table->id();
            $table->string('version')->nullable();
            $table->text('update_log')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('update_logs');
    }
};
