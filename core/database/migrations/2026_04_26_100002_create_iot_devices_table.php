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
        if (!Schema::hasTable('iot_devices')) {
            Schema::create('iot_devices', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
                $table->string('type'); // lights, temperature, curtains, tv
                $table->string('name')->nullable();
                $table->string('status')->default('off'); // on, off, open, closed, value (e.g. 22)
                $table->json('settings')->nullable();
                $table->boolean('is_online')->default(true);
                $table->timestamps();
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
        Schema::dropIfExists('iot_devices');
    }
};
