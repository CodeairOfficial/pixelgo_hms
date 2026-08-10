<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->unsignedBigInteger('hrm_department_id')->nullable()->after('role_id');
            $table->unsignedBigInteger('hrm_position_id')->nullable()->after('hrm_department_id');
        });
    }

    public function down()
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->dropColumn(['hrm_department_id', 'hrm_position_id']);
        });
    }
};
