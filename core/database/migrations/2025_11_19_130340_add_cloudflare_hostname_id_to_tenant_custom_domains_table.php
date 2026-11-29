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
        // Moved after the create (2025_11_19_130339): this alter ran before
        // the table existed on a fresh install. Guarded so a live database
        // that already has the column simply no-ops.
        if (!Schema::hasTable('tenant_custom_domains') || !Schema::hasColumn('tenant_custom_domains', 'cloudflare_record_id') || Schema::hasColumn('tenant_custom_domains', 'cloudflare_hostname_id')) {
            return;
        }
        Schema::table('tenant_custom_domains', function (Blueprint $table) {
            $table->string('cloudflare_hostname_id')->nullable()->after('cloudflare_record_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenant_custom_domains', function (Blueprint $table) {
            //
        });
    }
};
