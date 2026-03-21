<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('housekeeping_tasks')) { return; }
        Schema::table('housekeeping_tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('housekeeping_tasks', 'floor')) {
                $table->string('floor')->nullable()->after('room_id');
            }
            if (!Schema::hasColumn('housekeeping_tasks', 'type')) {
                $table->string('type')->default('room_cleaning')->after('floor');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('housekeeping_tasks')) { return; }
        Schema::table('housekeeping_tasks', function (Blueprint $table) {
            if (Schema::hasColumn('housekeeping_tasks', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('housekeeping_tasks', 'floor')) {
                $table->dropColumn('floor');
            }
        });
    }
};

