<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `notification_templates`.
 *
 * No migration in the repo ever created this table, yet the
 * NotificationTemplate model, the notify system and three later
 * migrations (2026_07_13_000004 adds whatsapp columns,
 * 2026_07_13_000005 copies sms_body to whatsapp_body,
 * 2026_07_13_000006 seeds check-in/check-out templates) all use it.
 * Columns are taken from the template seed inserts in 000006.
 * whatsapp_status / whatsapp_body are NOT created here: the 000004
 * migration adds them (guarded).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('notification_templates')) {
            return;
        }

        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('act')->unique();
            $table->string('name');
            $table->string('subject')->nullable();
            $table->string('push_title')->nullable();
            $table->text('email_body')->nullable();
            $table->text('sms_body')->nullable();
            $table->text('push_body')->nullable();
            $table->text('shortcodes')->nullable();
            $table->tinyInteger('email_status')->default(1);
            $table->tinyInteger('sms_status')->default(1);
            $table->tinyInteger('push_status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_templates');
    }
};
