<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `extensions`.
 *
 * No migration in the repo ever created it, yet the login layouts query
 * Extension::where('act', 'custom-captcha')->where('status', 1), so
 * /vendor and /admin 500 without it. Columns are taken from the
 * Extension model (shortcode cast to object, script used by
 * generateScript, name ordered in the admin list) and the GlobalStatus
 * trait (status column).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('extensions')) {
            return;
        }

        Schema::create('extensions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('act')->unique();
            $table->tinyInteger('status')->default(1);
            $table->text('shortcode')->nullable();
            $table->text('script')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extensions');
    }
};
