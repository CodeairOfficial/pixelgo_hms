<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('hotel_settings', 'theme_template_id')) {
                $table->unsignedBigInteger('theme_template_id')->nullable();
            }
        });
    }

    public function down(): void
    {
    }
};

