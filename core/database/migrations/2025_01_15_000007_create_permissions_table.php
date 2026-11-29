<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `permissions`.
 *
 * No migration in the repo ever created this table, yet the Role model,
 * the permission seeders (SimplifyPermissionsSeeder truncates
 * `permission_role` and firstOrCreates Permission rows by code/name/group)
 * and the roles fix migration (2025_11_21_000005) all assume it exists.
 * Live must have had it created outside migrations.
 *
 * Permission has $timestamps = false, so no timestamps columns.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('permissions')) {
            return;
        }

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 191)->unique();
            $table->string('name', 191);
            $table->string('group', 191)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
