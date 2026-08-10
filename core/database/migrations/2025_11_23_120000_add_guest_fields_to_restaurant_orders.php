<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurant_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_orders', 'guest_id')) {
                $table->unsignedBigInteger('guest_id')->nullable()->after('booking_id');
            }
            if (!Schema::hasColumn('restaurant_orders', 'guest_name')) {
                $table->string('guest_name')->nullable()->after('guest_id');
            }
            if (!Schema::hasColumn('restaurant_orders', 'guest_email')) {
                $table->string('guest_email')->nullable()->after('guest_name');
            }
            if (!Schema::hasColumn('restaurant_orders', 'guest_mobile')) {
                $table->string('guest_mobile')->nullable()->after('guest_email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('restaurant_orders', function (Blueprint $table) {
            if (Schema::hasColumn('restaurant_orders', 'guest_mobile')) {
                $table->dropColumn('guest_mobile');
            }
            if (Schema::hasColumn('restaurant_orders', 'guest_email')) {
                $table->dropColumn('guest_email');
            }
            if (Schema::hasColumn('restaurant_orders', 'guest_name')) {
                $table->dropColumn('guest_name');
            }
            if (Schema::hasColumn('restaurant_orders', 'guest_id')) {
                $table->dropColumn('guest_id');
            }
        });
    }
};
