<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `owner_notifications`.
 *
 * No migration in the repo ever created this table, yet
 * NotificationService, the payment flow and the owner panel (via
 * AppServiceProvider's shared view data) all read/write it, and the
 * 2026_03_28_122644 migration adds a `message` column to it. Columns
 * are taken from the code that writes them. `message` is NOT created
 * here: the 2026_03_28 migration adds it after `title`.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('owner_notifications')) {
            return;
        }

        Schema::create('owner_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('title')->nullable();
            $table->string('click_url')->nullable();
            $table->tinyInteger('is_read')->default(0);
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('owner_notifications');
    }
};
