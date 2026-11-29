<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * S25: map pin coordinates for business outlets. The outlet edit
     * form and the CMS outlets table already read/write
     * latitude/longitude, guarded by Schema::hasColumn, so this
     * migration only activates the columns. DO NOT run against the
     * live DB by hand — it ships in the deploy package and runs in
     * migration order with the rest.
     */
    public function up(): void
    {
        Schema::table('business_outlets', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('address');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('business_outlets', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};
