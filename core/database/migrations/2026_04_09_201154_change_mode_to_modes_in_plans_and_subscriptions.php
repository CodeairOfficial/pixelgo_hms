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
        Schema::table('business_plans', function (Blueprint $table) {
            $table->text('modes')->nullable()->after('name')->comment('JSON array of selected modes');
        });

        Schema::table('owner_subscriptions', function (Blueprint $table) {
            $table->text('modes')->nullable()->after('business_plan_id')->comment('JSON array of selected modes');
        });
        
        // Populate new modes from old mode
        \DB::statement("UPDATE business_plans SET modes = JSON_ARRAY('hotel', 'restaurant', 'bar', 'banquet', 'resort') WHERE mode = 'combined'");
        \DB::statement("UPDATE business_plans SET modes = JSON_ARRAY(mode) WHERE mode != 'combined'");
        
        \DB::statement("UPDATE owner_subscriptions SET modes = JSON_ARRAY('hotel', 'restaurant', 'bar', 'banquet', 'resort') WHERE mode = 'combined'");
        \DB::statement("UPDATE owner_subscriptions SET modes = JSON_ARRAY(mode) WHERE mode != 'combined'");

        Schema::table('business_plans', function (Blueprint $table) {
            $table->dropColumn('mode');
        });

        Schema::table('owner_subscriptions', function (Blueprint $table) {
            $table->dropColumn('mode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_plans', function (Blueprint $table) {
            $table->string('mode')->nullable();
        });
        Schema::table('owner_subscriptions', function (Blueprint $table) {
            $table->string('mode')->nullable();
        });
        
        \DB::statement("UPDATE business_plans SET mode = JSON_UNQUOTE(JSON_EXTRACT(modes, '$[0]'))");
        \DB::statement("UPDATE owner_subscriptions SET mode = JSON_UNQUOTE(JSON_EXTRACT(modes, '$[0]'))");

        Schema::table('business_plans', function (Blueprint $table) {
            $table->dropColumn('modes');
        });
        Schema::table('owner_subscriptions', function (Blueprint $table) {
            $table->dropColumn('modes');
        });
    }
};
