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
        Schema::create('razorpay_transfers', function (Blueprint $table) {
            $table->id();
            $table->integer('payment_log_id')->default(0)->comment('0 if tracking deposit payment, else log ID');
            $table->integer('booking_id')->default(0);
            $table->integer('owner_id')->comment('Vendor ID');
            $table->string('transfer_id')->nullable()->comment('Razorpay transfer reference');
            $table->decimal('amount', 28, 8)->default(0)->comment('Vendor settlement amount');
            $table->decimal('platform_fee_retained', 28, 8)->default(0)->comment('Super admin commission');
            $table->string('status')->default('pending');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('razorpay_transfers');
    }
};
