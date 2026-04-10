<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('amenities', function (Blueprint $table) {
            if (!Schema::hasColumn('amenities', 'business_modes')) {
                $table->text('business_modes')->nullable()->after('status')->comment('JSON array of modes');
            }
        });
        Schema::table('facilities', function (Blueprint $table) {
            if (!Schema::hasColumn('facilities', 'business_modes')) {
                $table->text('business_modes')->nullable()->after('status')->comment('JSON array of modes');
            }
        });
        Schema::table('bed_types', function (Blueprint $table) {
            if (!Schema::hasColumn('bed_types', 'business_modes')) {
                $table->text('business_modes')->nullable()->after('name')->comment('JSON array of modes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('amenities', function (Blueprint $table) {
            $table->dropColumn('business_modes');
        });
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn('business_modes');
        });
        Schema::table('bed_types', function (Blueprint $table) {
            $table->dropColumn('business_modes');
        });
    }
};
