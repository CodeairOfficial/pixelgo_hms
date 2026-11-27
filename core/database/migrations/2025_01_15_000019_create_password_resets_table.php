<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `password_resets` (shared by the users,
 * admins, owners, resellers and guests password brokers in
 * config/auth.php, which notes "shared password_resets table already
 * exists, no migration" — but no migration ever created it).
 * Laravel standard shape, with token already at varchar(255): the
 * 2026_11_12 widen migration exists because the token holds a bcrypt
 * hash. No `id` column: the forgot-password flow deletes by email and
 * notes an Eloquent delete would 500 on a missing id.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('password_resets')) {
            return;
        }

        Schema::create('password_resets', function (Blueprint $table) {
            $table->string('email')->index();
            $table->string('token', 255)->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_resets');
    }
};
