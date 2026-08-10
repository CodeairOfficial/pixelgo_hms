<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            if (!Schema::hasColumn('rooms', 'floor')) {
                $table->string('floor')->nullable()->after('room_number');
                $table->index(['owner_id', 'hotel_id', 'floor']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            if (Schema::hasColumn('rooms', 'floor')) {
                $table->dropIndex(['owner_id', 'hotel_id', 'floor']);
                $table->dropColumn('floor');
            }
        });
    }
};

