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
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('general_settings', 'channex_config')) {
                    $table->text('channex_config')->nullable()->after('whatsapp_config');
                }
                if (!Schema::hasColumn('general_settings', 'channex_status')) {
                    $table->tinyInteger('channex_status')->default(0)->after('channex_config');
                }
            });
        }

        if (Schema::hasTable('hotels')) {
            Schema::table('hotels', function (Blueprint $table) {
                if (!Schema::hasColumn('hotels', 'channex_property_id')) {
                    $table->string('channex_property_id', 50)->nullable()->after('business_type');
                }
                if (!Schema::hasColumn('hotels', 'channex_sync_enabled')) {
                    $table->tinyInteger('channex_sync_enabled')->default(0)->after('channex_property_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (Schema::hasColumn('general_settings', 'channex_config')) {
                    $table->dropColumn('channex_config');
                }
                if (Schema::hasColumn('general_settings', 'channex_status')) {
                    $table->dropColumn('channex_status');
                }
            });
        }

        if (Schema::hasTable('hotels')) {
            Schema::table('hotels', function (Blueprint $table) {
                if (Schema::hasColumn('hotels', 'channex_property_id')) {
                    $table->dropColumn('channex_property_id');
                }
                if (Schema::hasColumn('hotels', 'channex_sync_enabled')) {
                    $table->dropColumn('channex_sync_enabled');
                }
            });
        }
    }
};
