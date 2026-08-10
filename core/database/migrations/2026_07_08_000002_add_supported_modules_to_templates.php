<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('templates')) {
            Schema::table('templates', function (Blueprint $table) {
                if (!Schema::hasColumn('templates', 'supported_modules')) {
                    $table->json('supported_modules')->nullable()->after('category')
                        ->comment('JSON array of supported business modules: hotel,restaurant,bar,banquet,resort');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('templates')) {
            Schema::table('templates', function (Blueprint $table) {
                if (Schema::hasColumn('templates', 'supported_modules')) {
                    $table->dropColumn('supported_modules');
                }
            });
        }
    }
};
