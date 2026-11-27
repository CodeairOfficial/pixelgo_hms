<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * changelog_views.user_type was ENUM('admin','owner'), but
 * ResellerController::markAsViewed passes 'reseller', so every reseller
 * mark-as-viewed call failed with a database integrity error. Widen the
 * enum to include 'reseller'. No code change: the controller already
 * passes the right value.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('changelog_views') && Schema::hasColumn('changelog_views', 'user_type')) {
            DB::statement("ALTER TABLE `changelog_views` MODIFY `user_type` ENUM('admin','owner','reseller') NOT NULL");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('changelog_views') && Schema::hasColumn('changelog_views', 'user_type')) {
            DB::statement("ALTER TABLE `changelog_views` MODIFY `user_type` ENUM('admin','owner') NOT NULL");
        }
    }
};
