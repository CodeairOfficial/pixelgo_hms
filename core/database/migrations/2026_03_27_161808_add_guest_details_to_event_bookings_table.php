<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('event_bookings', function (Blueprint $table) {
            $table->string('guest_name')->nullable()->after('event_name');
            $table->string('guest_phone')->nullable()->after('guest_name');
        });
        // ->change() needs doctrine/dbal, which is not installed; the
        // base create already defines event_name nullable, so this only
        // matters on a database where it is still NOT NULL.
        $nullable = DB::selectOne("SELECT IS_NULLABLE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'event_bookings' AND COLUMN_NAME = 'event_name'");
        if ($nullable && $nullable->IS_NULLABLE === 'NO') {
            DB::statement("ALTER TABLE `event_bookings` MODIFY `event_name` varchar(255) NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_bookings', function (Blueprint $table) {
            $table->dropColumn(['guest_name', 'guest_phone']);
        });
        $nullable = DB::selectOne("SELECT IS_NULLABLE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'event_bookings' AND COLUMN_NAME = 'event_name'");
        if ($nullable && $nullable->IS_NULLABLE === 'YES') {
            DB::statement("ALTER TABLE `event_bookings` MODIFY `event_name` varchar(255) NOT NULL");
        }
    }
};
