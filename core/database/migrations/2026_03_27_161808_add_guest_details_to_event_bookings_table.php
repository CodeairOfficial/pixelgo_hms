<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
            $table->string('event_name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_bookings', function (Blueprint $table) {
            $table->dropColumn(['guest_name', 'guest_phone']);
            $table->string('event_name')->nullable(false)->change();
        });
    }
};
