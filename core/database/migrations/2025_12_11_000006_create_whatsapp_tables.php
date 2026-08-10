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
        Schema::create('wa_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('whatsapp_number', 100)->nullable();
            $table->integer('chat_enable')->default(0); // 0 or 1
            $table->integer('order_enable')->default(0); // 0 or 1
            $table->integer('status')->default(1);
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
        Schema::dropIfExists('wa_settings');
    }
};
