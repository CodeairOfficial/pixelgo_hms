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
        Schema::table('general_settings', function (Blueprint $table) {
            $table->integer('default_grace_period_minutes')->default(15)->after('auto_scan_printers')->comment('Default grace period in minutes for late checkout');
            $table->integer('late_checkout_hourly_limit')->default(4)->after('default_grace_period_minutes')->comment('Number of hours before switching from hourly to daily charge');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->dropColumn(['default_grace_period_minutes', 'late_checkout_hourly_limit']);
        });
    }
};