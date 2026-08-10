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
        Schema::create('owner_payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('owner_id');
            $table->string('gateway_name')->comment('payu, cashfree, phonepe, paytm, ccavenue, gokwik, upi, bank_transfer');
            $table->text('credentials')->nullable()->comment('Encrypted JSON array of keys, UPI IDs, Bank details, etc.');
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owner_payment_gateways');
    }
};
