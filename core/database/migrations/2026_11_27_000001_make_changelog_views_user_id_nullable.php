<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * changelog_views.user_id was NOT NULL, so any caller that marks a
 * changelog viewed without an authenticated user id fails with a
 * database integrity error. Make it nullable (the unique key on
 * changelog_id/user_id/user_type still applies; MySQL allows multiple
 * NULLs in a unique key).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('changelog_views') && Schema::hasColumn('changelog_views', 'user_id')) {
            DB::statement('ALTER TABLE `changelog_views` MODIFY `user_id` bigint(20) UNSIGNED NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('changelog_views') && Schema::hasColumn('changelog_views', 'user_id')) {
            DB::statement('ALTER TABLE `changelog_views` MODIFY `user_id` bigint(20) UNSIGNED NOT NULL');
        }
    }
};
