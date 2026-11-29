<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `owner_password_resets`.
 *
 * No migration in the repo ever created it, yet the owner
 * forgot-password flow (Api/Owner/Auth/ForgotPasswordController) writes
 * email / bcrypt-hashed token / created_at rows and reads them back by
 * email. Token is already varchar(255): the 2026_11_12 widen migration
 * exists because the token holds a bcrypt hash.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('owner_password_resets')) {
            return;
        }

        Schema::create('owner_password_resets', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('token', 255)->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('owner_password_resets');
    }
};
