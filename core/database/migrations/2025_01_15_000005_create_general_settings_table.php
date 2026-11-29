<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `general_settings`.
 *
 * No migration in the repo ever created this table, yet 9+ migrations add
 * columns to it and the whole app reads GeneralSetting::first() at boot.
 * Live must have had it created outside migrations. This file reconstructs
 * the base columns from the code that reads/writes them
 * (Admin/Api GeneralSettingController, GeneralSetting model casts/hidden).
 *
 * It contains ONLY columns no later migration adds, so the later
 * add-column migrations still apply cleanly:
 *  - google_maps_api_key, default_printer, auto_scan_printers target,
 *    grace-period, openweather, commission, newsletter, whatsapp,
 *    channex and gst_calculation_mode columns are all added later.
 *  - Columns kept here because later migrations reference them with
 *    after(): sn, sms_template, sms_config, auto_scan_printers.
 *  - wn is kept here too; the whatsapp migration adds it guarded by
 *    hasColumn, so it no-ops on a fresh install.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('general_settings')) {
            return;
        }

        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name', 40)->nullable();
            $table->string('cur_text', 40)->nullable();
            $table->string('cur_sym', 40)->nullable();
            $table->integer('paginate_number')->default(10);
            $table->string('base_color', 6)->nullable();
            $table->tinyInteger('currency_format')->default(1);
            $table->integer('max_star_rating')->default(5);
            $table->integer('popularity_count_from')->default(1);
            $table->integer('room_extension_hours_limit')->default(1);
            $table->decimal('bill_per_month', 28, 8)->default(0);
            $table->integer('payment_before')->default(1);
            $table->json('remind_before_days')->nullable();
            $table->integer('maximum_payment_month')->default(12);
            $table->string('app_video')->nullable();
            $table->text('mail_config')->nullable();
            $table->text('sms_config')->nullable();
            $table->text('sms_template')->nullable();
            $table->text('email_template')->nullable();
            $table->text('system_info')->nullable();
            $table->text('global_shortcodes')->nullable();
            $table->text('socialite_credentials')->nullable();
            $table->text('firebase_config')->nullable();
            $table->tinyInteger('kv')->default(0);
            $table->tinyInteger('ev')->default(0);
            $table->tinyInteger('en')->default(0);
            $table->tinyInteger('sv')->default(0);
            $table->tinyInteger('sn')->default(0);
            $table->tinyInteger('wn')->default(0);
            $table->tinyInteger('pn')->default(0);
            $table->tinyInteger('force_ssl')->default(0);
            $table->tinyInteger('secure_password')->default(0);
            $table->tinyInteger('registration')->default(0);
            $table->tinyInteger('agree')->default(0);
            $table->tinyInteger('multi_language')->default(0);
            $table->tinyInteger('is_enable_owner_request')->default(0);
            $table->tinyInteger('auto_scan_printers')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};
