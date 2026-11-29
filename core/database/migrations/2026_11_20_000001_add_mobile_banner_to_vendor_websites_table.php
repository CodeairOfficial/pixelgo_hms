<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('vendor_websites') && !Schema::hasColumn('vendor_websites', 'mobile_banner')) {
            Schema::table('vendor_websites', function (Blueprint $table) {
                $table->string('mobile_banner')->nullable()->after('og_image');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('vendor_websites') && Schema::hasColumn('vendor_websites', 'mobile_banner')) {
            Schema::table('vendor_websites', function (Blueprint $table) {
                $table->dropColumn('mobile_banner');
            });
        }
    }
};
