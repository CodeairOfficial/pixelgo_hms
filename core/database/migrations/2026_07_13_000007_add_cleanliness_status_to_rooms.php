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
        if (Schema::hasTable('rooms') && !Schema::hasColumn('rooms', 'cleanliness_status')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->string('cleanliness_status', 20)->default('clean')->after('status');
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
        if (Schema::hasTable('rooms') && Schema::hasColumn('rooms', 'cleanliness_status')) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->dropColumn('cleanliness_status');
            });
        }
    }
};
