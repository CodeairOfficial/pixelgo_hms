<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Base create already contains check_in_time/check_out_time.
            if (!Schema::hasColumn('bookings', 'check_in_time')) {
                $table->time('check_in_time')->nullable()->after('check_in');
            }
            if (!Schema::hasColumn('bookings', 'check_out_time')) {
                $table->time('check_out_time')->nullable()->after('check_out');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('check_in_time');
            $table->dropColumn('check_out_time');
        });
    }
};
