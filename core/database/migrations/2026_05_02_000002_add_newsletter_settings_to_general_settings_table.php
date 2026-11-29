<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->boolean('newsletter_enabled')->default(true);
            $table->string('newsletter_success_message')->default('Subscribed successfully');
            $table->string('newsletter_already_message')->default('You are already subscribed');
            $table->string('newsletter_disabled_message')->default('Newsletter is currently disabled');
        });
    }

    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->dropColumn([
                'newsletter_enabled',
                'newsletter_success_message',
                'newsletter_already_message',
                'newsletter_disabled_message',
            ]);
        });
    }
};

