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
            // Base create already has hourly_price; only rename on a
            // database that still has the old hourly_fare column.
            if (Schema::hasColumn('room_types', 'hourly_fare') && !Schema::hasColumn('room_types', 'hourly_price')) {
                $table->renameColumn('hourly_fare', 'hourly_price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_types', function (Blueprint $table) {
            $table->renameColumn('hourly_price', 'hourly_fare');
        });
    }
};
