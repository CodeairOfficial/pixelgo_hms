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
        Schema::table('owners', function (Blueprint $table) {
            $table->string('razorpay_account_id')->nullable();
            // Base create already has kyc_status as tinyInteger 0/1/2,
            // which the KycController code uses; do not add the string
            // column this migration originally added.
            $table->string('bank_account_number')->nullable();
            $table->string('bank_ifsc')->nullable();
            $table->string('pan_number')->nullable();
            $table->string('gst_number')->nullable();
            $table->string('business_type')->default('individual');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->dropColumn([
                'razorpay_account_id',
                'bank_account_number',
                'bank_ifsc',
                'pan_number',
                'gst_number',
                'business_type'
            ]);
        });
    }
};
