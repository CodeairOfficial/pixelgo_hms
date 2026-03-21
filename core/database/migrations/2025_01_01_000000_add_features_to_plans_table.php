<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('plans', function (Blueprint $table) {
            if (!Schema::hasColumn('plans', 'max_hotels')) {
                $table->integer('max_hotels')->default(1);
            }
            if (!Schema::hasColumn('plans', 'hotel_features')) {
                $table->json('hotel_features')->nullable(); // Stores ['all'] or specific features
            }
            if (!Schema::hasColumn('plans', 'restaurant_features')) {
                $table->json('restaurant_features')->nullable(); // Stores ['all'] or specific features
            }
            if (!Schema::hasColumn('plans', 'allow_custom_domain')) {
                $table->boolean('allow_custom_domain')->default(false);
            }
            if (!Schema::hasColumn('plans', 'integration_features')) {
                $table->json('integration_features')->nullable(); // ['google_maps', 'weather', 'whatsapp']
            }
            if (!Schema::hasColumn('plans', 'is_trial')) {
                $table->boolean('is_trial')->default(false);
            }
            if (!Schema::hasColumn('plans', 'trial_days')) {
                $table->integer('trial_days')->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Non-destructive
    }
};
