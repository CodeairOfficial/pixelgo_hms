<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banquet_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('banquet_bookings', 'start_time')) {
                $table->time('start_time')->nullable()->after('event_date');
            }
            if (!Schema::hasColumn('banquet_bookings', 'end_time')) {
                $table->time('end_time')->nullable()->after('start_time');
            }
            if (!Schema::hasColumn('banquet_bookings', 'buffer_minutes')) {
                $table->integer('buffer_minutes')->default(60)->after('end_time');
            }
        });
    }

    public function down(): void
    {
        Schema::table('banquet_bookings', function (Blueprint $table) {
            if (Schema::hasColumn('banquet_bookings', 'start_time')) {
                $table->dropColumn('start_time');
            }
            if (Schema::hasColumn('banquet_bookings', 'end_time')) {
                $table->dropColumn('end_time');
            }
            if (Schema::hasColumn('banquet_bookings', 'buffer_minutes')) {
                $table->dropColumn('buffer_minutes');
            }
        });
    }
};
