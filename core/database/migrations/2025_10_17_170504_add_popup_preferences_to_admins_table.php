<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            // Base create already contains both columns.
            if (!Schema::hasColumn('admins', 'hide_cron_popup')) {
                $table->boolean('hide_cron_popup')->default(false)->after('remember_token');
            }
            if (!Schema::hasColumn('admins', 'hide_changelog_popup')) {
                $table->boolean('hide_changelog_popup')->default(false)->after('hide_cron_popup');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['hide_cron_popup', 'hide_changelog_popup']);
        });
    }
};
