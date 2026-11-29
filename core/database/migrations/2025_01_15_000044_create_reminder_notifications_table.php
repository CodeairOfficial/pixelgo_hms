<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `reminder_notifications`.
 *
 * CronController::sendUpcomingPaymentNotification checks ReminderNotification by owner_id + send_at date and creates owner_id + send_at rows.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('reminder_notifications')) {
            return;
        }

        Schema::create('reminder_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->timestamp('send_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminder_notifications');
    }
};
