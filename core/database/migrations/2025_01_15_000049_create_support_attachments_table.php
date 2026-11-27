<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `support_attachments`.
 *
 * SupportTicketManager::storeSupportAttachments writes support_message_id + attachment; SupportMessage hasMany attachments by support_message_id.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('support_attachments')) {
            return;
        }

        Schema::create('support_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('support_message_id')->default(0);
            $table->string('attachment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_attachments');
    }
};
