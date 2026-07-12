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
        if (Schema::hasTable('room_types')) {
            Schema::table('room_types', function (Blueprint $table) {
                if (!Schema::hasColumn('room_types', 'channex_room_type_id')) {
                    $table->string('channex_room_type_id', 50)->nullable()->after('daily_price');
                }
                if (!Schema::hasColumn('room_types', 'channex_rate_plan_id')) {
                    $table->string('channex_rate_plan_id', 50)->nullable()->after('channex_room_type_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('room_types')) {
            Schema::table('room_types', function (Blueprint $table) {
                if (Schema::hasColumn('room_types', 'channex_room_type_id')) {
                    $table->dropColumn('channex_room_type_id');
                }
                if (Schema::hasColumn('room_types', 'channex_rate_plan_id')) {
                    $table->dropColumn('channex_rate_plan_id');
                }
            });
        }
    }
};
