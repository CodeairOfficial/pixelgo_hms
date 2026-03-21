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
        Schema::table('bookings', function (Blueprint $table) {
            $table->index(['status', 'check_in']);
            $table->index(['status', 'check_out']);
            $table->index('created_at');
        });

        Schema::table('restaurant_orders', function (Blueprint $table) {
            $table->index('status');
            $table->index('created_at');
            $table->index(['table_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['status', 'check_in']);
            $table->dropIndex(['status', 'check_out']);
            $table->dropIndex('created_at');
        });

        Schema::table('restaurant_orders', function (Blueprint $table) {
            $table->dropIndex('status');
            $table->dropIndex('created_at');
            $table->dropIndex(['table_id', 'status']);
        });
    }
};
