<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('hotel_settings', 'kyc_required_for_booking')) {
                $table->boolean('kyc_required_for_booking')->default(false)->after('cancellation_policy');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hotel_settings', function (Blueprint $table) {
            if (Schema::hasColumn('hotel_settings', 'kyc_required_for_booking')) {
                $table->dropColumn('kyc_required_for_booking');
            }
        });
    }
};

