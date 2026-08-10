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
        Schema::table('banquet_bookings', function (Blueprint $table) {
            $table->integer('user_id')->default(0)->after('owner_id');
            $table->integer('venue_id')->default(0)->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banquet_bookings', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'venue_id']);
        });
    }
};
