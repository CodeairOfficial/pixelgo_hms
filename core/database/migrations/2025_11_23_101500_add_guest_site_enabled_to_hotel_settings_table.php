<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('hotel_settings', 'guest_site_enabled')) {
                $table->boolean('guest_site_enabled')->default(false);
            }
        });
    }

    public function down(): void
    {
        
    }
};
