<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('staff', function (Blueprint $table) {
            // Check if columns exist before adding
            if (!Schema::hasColumn('staff', 'hrm_department_id')) {
                $table->unsignedBigInteger('hrm_department_id')->nullable()->after('department');
            }
            if (!Schema::hasColumn('staff', 'hrm_position_id')) {
                $table->unsignedBigInteger('hrm_position_id')->nullable()->after('position');
            }
        });
    }

    public function down()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn(['hrm_department_id', 'hrm_position_id']);
        });
    }
};
