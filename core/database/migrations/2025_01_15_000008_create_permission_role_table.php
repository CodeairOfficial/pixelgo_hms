<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pivot table for Role <-> Permission.
 *
 * Both models define belongsToMany() with no explicit table, so Laravel
 * uses the alphabetical default `permission_role`. No migration ever
 * created it (and no migration creates `role_permission` either); the
 * seeder truncates `permission_role`, so this is the table the code
 * actually uses. Do NOT create a `role_permission` table.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('permission_role')) {
            return;
        }

        Schema::create('permission_role', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
            $table->primary(['permission_id', 'role_id']);
            $table->foreign('permission_id')->references('id')->on('permissions')->onDelete('cascade');
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permission_role');
    }
};
