<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_pages', function (Blueprint $table) {
            if (!Schema::hasColumn('website_pages', 'module_type')) {
                $table->string('module_type', 50)->nullable()->after('hotel_id')
                    ->comment('hotel|restaurant|bar|banquet|resort');
            }
        });
    }

    public function down(): void
    {
        Schema::table('website_pages', function (Blueprint $table) {
            $table->dropColumn('module_type');
        });
    }
};
