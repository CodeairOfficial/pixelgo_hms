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
        Schema::create('guest_companions', function (Blueprint $table) {
            $table->id();
            // guests.id is bigint UNSIGNED; a signed bigInteger here
            // mismatches it and the FK fails with errno 150.
            $table->unsignedBigInteger('guest_id');
            $table->string('name');
            $table->string('relation')->nullable(); // Family, Friend, etc.
            $table->string('mobile')->nullable();
            $table->string('id_proof_type')->nullable();
            $table->string('id_proof_number')->nullable();
            $table->timestamps();

            $table->foreign('guest_id')->references('id')->on('guests')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('guest_companions');
    }
};
