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
        Schema::create('owners', function (Blueprint $table) {
            $table->id();
            $table->string('firstname', 40)->nullable();
            $table->string('lastname', 40)->nullable();
            $table->string('username', 40)->unique();
            $table->string('email', 40)->unique();
            $table->string('dial_code', 10)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('country_code', 10)->nullable();
            $table->string('country_name', 80)->nullable();
            $table->string('city', 50)->nullable();
            $table->string('state', 50)->nullable();
            $table->string('zip', 10)->nullable();
            $table->text('address')->nullable();
            $table->tinyInteger('status')->default(1)->comment('0: banned, 1: active, 2: request');
            $table->tinyInteger('kyc_status')->default(0)->comment('0: unverified, 1: pending, 2: verified');
            $table->tinyInteger('ev')->default(0)->comment('0: email unverified, 1: email verified');
            $table->tinyInteger('sv')->default(0)->comment('0: mobile unverified, 1: mobile verified');
            $table->tinyInteger('ts')->default(0)->comment('0: 2FA off, 1: 2FA on');
            $table->tinyInteger('tv')->default(1)->comment('0: 2FA unverified, 1: 2FA verified');
            $table->string('tsc', 255)->nullable();
            $table->decimal('balance', 28, 8)->default(0);
            $table->text('kyc_data')->nullable();
            $table->string('kyc_rejection_reason', 255)->nullable();
            $table->string('ver_code', 40)->nullable();
            $table->timestamp('ver_code_send_at')->nullable();
            $table->text('form_data')->nullable();
            $table->tinyInteger('is_featured')->default(0)->comment('0: no, 1: yes');
            $table->date('expire_at')->nullable();
            $table->unsignedBigInteger('parent_id')->default(0);
            $table->unsignedBigInteger('role_id')->nullable();
            $table->boolean('auto_payment')->default(false);
            $table->string('razorpay_customer_id')->nullable();
            $table->boolean('hide_cron_popup')->default(false);
            $table->boolean('hide_changelog_popup')->default(false);
            $table->string('remember_token')->nullable();
            $table->timestamps();

            $table->foreign('role_id')->references('id')->on('roles')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owners');
    }
};