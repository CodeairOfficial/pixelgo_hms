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
        Schema::create('tenant_custom_domains', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->string('custom_domain')->unique();
            $table->string('cname_target');
            $table->string('verification_token')->nullable();
            $table->string('verification_method')->default('cname');
            $table->string('verification_status')->default('pending');
            $table->boolean('is_active')->default(false);
            $table->timestamp('last_verified_at')->nullable();
            $table->string('cloudflare_zone_id')->nullable();
            $table->string('cloudflare_record_id')->nullable();
            $table->string('ssl_status')->default('none');
            $table->timestamp('ssl_last_checked_at')->nullable();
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
        Schema::dropIfExists('tenant_custom_domains');
    }
};