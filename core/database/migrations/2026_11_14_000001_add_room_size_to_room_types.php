<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * S19: room size (sq ft) for room types. The room-type form and
     * list already read/write room_size, guarded by
     * Schema::hasColumn, so this migration only activates the column.
     * DO NOT run against the live DB by hand — it ships in the deploy
     * package and runs in migration order with the rest.
     */
    public function up(): void
    {
        Schema::table('room_types', function (Blueprint $table) {
            $table->decimal('room_size', 10, 2)->nullable()->after('daily_price');
        });
    }

    public function down(): void
    {
        Schema::table('room_types', function (Blueprint $table) {
            $table->dropColumn('room_size');
        });
    }
};
