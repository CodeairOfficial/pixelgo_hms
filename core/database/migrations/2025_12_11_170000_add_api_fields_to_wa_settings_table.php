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
        Schema::table('wa_settings', function (Blueprint $table) {
            $table->string('business_account_id', 255)->nullable()->after('whatsapp_number');
            $table->string('phone_number_id', 255)->nullable()->after('business_account_id');
            $table->text('access_token')->nullable()->after('phone_number_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wa_settings', function (Blueprint $table) {
            $table->dropColumn(['business_account_id', 'phone_number_id', 'access_token']);
        });
    }
};
