<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `user_logins`.
 *
 * SocialLogin and Api Auth Login/Register controllers write user_id, user_ip and geo/browser/os fields, reusing a prior row for the same IP; Admin ReportController lists by user_ip; ManageResellersController also filters by reseller_id.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user_logins')) {
            return;
        }

        Schema::create('user_logins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->default(0);
            $table->unsignedBigInteger('reseller_id')->nullable();
            $table->string('user_ip')->nullable();
            $table->string('longitude')->nullable();
            $table->string('latitude')->nullable();
            $table->string('city')->nullable();
            $table->string('country_code')->nullable();
            $table->string('country')->nullable();
            $table->string('browser')->nullable();
            $table->string('os')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_logins');
    }
};
