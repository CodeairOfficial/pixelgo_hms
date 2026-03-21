<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('hotel_settings', 'landing_page_enabled')) {
                $table->boolean('landing_page_enabled')->default(false);
            }
        });
    }

    public function down(): void
    {
        // Intentionally left empty to avoid dropping column in production inadvertently
    }
};

