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
        if (Schema::hasTable('owners')) {
            Schema::table('owners', function (Blueprint $table) {
                if (!Schema::hasColumn('owners', 'upi_id')) {
                    $table->string('upi_id')->nullable()->after('bank_ifsc');
                }
                if (!Schema::hasColumn('owners', 'upi_name')) {
                    $table->string('upi_name')->nullable()->after('upi_id');
                }
            });
        }

        if (Schema::hasTable('business_outlets')) {
            Schema::table('business_outlets', function (Blueprint $table) {
                if (!Schema::hasColumn('business_outlets', 'upi_id')) {
                    $table->string('upi_id')->nullable()->after('settings');
                }
                if (!Schema::hasColumn('business_outlets', 'upi_name')) {
                    $table->string('upi_name')->nullable()->after('upi_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('owners')) {
            Schema::table('owners', function (Blueprint $table) {
                $table->dropColumn(['upi_id', 'upi_name']);
            });
        }

        if (Schema::hasTable('business_outlets')) {
            Schema::table('business_outlets', function (Blueprint $table) {
                $table->dropColumn(['upi_id', 'upi_name']);
            });
        }
    }
};
