<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cleaning_workflows', function (Blueprint $table) {
            if (!Schema::hasColumn('cleaning_workflows', 'type')) {
                $table->string('type')->default('room_cleaning')->after('name');
            }
            if (!Schema::hasColumn('cleaning_workflows', 'room_id')) {
                $table->unsignedBigInteger('room_id')->nullable()->after('hotel_id');
            }
            if (!Schema::hasColumn('cleaning_workflows', 'floor')) {
                $table->string('floor')->nullable()->after('room_id');
            }
            $table->index(['type','room_id']);
        });
    }

    public function down(): void
    {
        Schema::table('cleaning_workflows', function (Blueprint $table) {
            if (Schema::hasColumn('cleaning_workflows', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('cleaning_workflows', 'room_id')) {
                $table->dropColumn('room_id');
            }
            if (Schema::hasColumn('cleaning_workflows', 'floor')) {
                $table->dropColumn('floor');
            }
        });
    }
};

