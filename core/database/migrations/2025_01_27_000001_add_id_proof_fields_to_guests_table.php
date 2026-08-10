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
        Schema::table('guests', function (Blueprint $table) {
            $table->string('id_proof_type')->nullable()->after('address');
            $table->string('id_proof_number')->nullable()->after('id_proof_type');
            $table->string('id_proof_front_image')->nullable()->after('id_proof_number');
            $table->string('id_proof_back_image')->nullable()->after('id_proof_front_image');
            $table->timestamp('id_proof_scanned_at')->nullable()->after('id_proof_back_image');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn([
                'id_proof_type',
                'id_proof_number', 
                'id_proof_front_image',
                'id_proof_back_image',
                'id_proof_scanned_at'
            ]);
        });
    }
};