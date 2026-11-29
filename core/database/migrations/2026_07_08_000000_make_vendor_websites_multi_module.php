<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('vendor_websites')) {
            Schema::table('vendor_websites', function (Blueprint $table) {
                if (!Schema::hasColumn('vendor_websites', 'website_type')) {
                    $table->string('website_type')->default('unified')->after('hotel_id')->comment('unified|single-module');
                }
            });

            Schema::table('vendor_websites', function (Blueprint $table) {
                // ->change() needs doctrine/dbal, which is not installed;
                // make hotel_id nullable with a raw MODIFY, only if it is
                // still NOT NULL.
                $nullable = DB::selectOne("SELECT IS_NULLABLE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'vendor_websites' AND COLUMN_NAME = 'hotel_id'");
                if ($nullable && $nullable->IS_NULLABLE === 'NO') {
                    DB::statement("ALTER TABLE `vendor_websites` MODIFY `hotel_id` bigint(20) UNSIGNED NULL");
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('vendor_websites')) {
            Schema::table('vendor_websites', function (Blueprint $table) {
                if (Schema::hasColumn('vendor_websites', 'website_type')) {
                    $table->dropColumn('website_type');
                }
            });
        }
    }
};
