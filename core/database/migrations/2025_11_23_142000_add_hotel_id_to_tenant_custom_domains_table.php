<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenant_custom_domains', function (Blueprint $table) {
            if (!Schema::hasColumn('tenant_custom_domains', 'hotel_id')) {
                $table->unsignedBigInteger('hotel_id')->nullable()->after('vendor_id');
                $table->index(['vendor_id', 'hotel_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('tenant_custom_domains', function (Blueprint $table) {
            if (Schema::hasColumn('tenant_custom_domains', 'hotel_id')) {
                $table->dropIndex(['vendor_id', 'hotel_id']);
                $table->dropColumn('hotel_id');
            }
        });
    }
};

