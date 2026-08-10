<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add business_type to hotels table to distinguish property types
     * (hotel, resort, restaurant, bar, banquet) under the same vendor.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('hotels', 'business_type')) {
            Schema::table('hotels', function (Blueprint $table) {
                $table->string('business_type')->default('hotel')->after('slug')
                      ->comment('hotel, resort, restaurant, bar, banquet');
                $table->index('business_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('hotels', 'business_type')) {
            Schema::table('hotels', function (Blueprint $table) {
                $table->dropIndex(['business_type']);
                $table->dropColumn('business_type');
            });
        }
    }
};
