<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('room_types', function (Blueprint $table) {
            // The base create already contains is_hourly_enabled (squashed
            // in later); guard so a fresh install does not duplicate it.
            if (!Schema::hasColumn('room_types', 'is_hourly_enabled')) {
                $table->boolean('is_hourly_enabled')->default(false)->after('hourly_price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_types', function (Blueprint $table) {
            $table->dropColumn('is_hourly_enabled');
        });
    }
};