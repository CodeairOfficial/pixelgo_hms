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
            $table->string('default_printer')->nullable()->after('google_maps_api_key');
            // Base create already contains auto_scan_printers (it is the
            // after() target of the grace-period migration).
            if (!Schema::hasColumn('general_settings', 'auto_scan_printers')) {
                $table->tinyInteger('auto_scan_printers')->default(0)->after('default_printer');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->dropColumn(['default_printer', 'auto_scan_printers']);
        });
    }
};
