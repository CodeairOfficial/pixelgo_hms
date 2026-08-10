<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
                $table->unsignedBigInteger('hotel_id')->nullable()->change();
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
