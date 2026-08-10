<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('contact_submissions')) {
            Schema::create('contact_submissions', function (Blueprint $table) {
                $table->id();
                $table->string('name')->index();
                $table->string('email')->index();
                $table->string('phone')->nullable();
                $table->string('subject')->nullable();
                $table->text('message');
                $table->string('ip_address', 64)->nullable();
                $table->tinyInteger('status')->default(0)->index()->comment('0: Unread, 1: Read, 2: Replied');
                $table->text('admin_notes')->nullable();
                $table->timestamp('replied_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_submissions');
    }
};
