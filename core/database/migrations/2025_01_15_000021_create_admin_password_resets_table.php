<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `admin_password_resets`.
 *
 * No migration in the repo ever created it, yet the admin
 * forgot/reset-password flow (Admin/Auth/ForgotPasswordController and
 * ResetPasswordController) writes email / token / created_at rows and
 * reads them back by token + status, ordered by id. Columns are taken
 * from that flow.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admin_password_resets')) {
            return;
        }

        Schema::create('admin_password_resets', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('token', 255)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_password_resets');
    }
};
