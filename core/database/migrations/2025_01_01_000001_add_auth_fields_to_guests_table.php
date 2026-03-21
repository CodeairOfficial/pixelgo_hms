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
            if (!Schema::hasColumn('guests', 'password')) {
                $table->string('password')->nullable();
            }
            if (!Schema::hasColumn('guests', 'remember_token')) {
                $table->rememberToken();
            }
            if (!Schema::hasColumn('guests', 'username')) {
                $table->string('username')->nullable()->unique();
            }
            if (!Schema::hasColumn('guests', 'status')) {
                $table->boolean('status')->default(1);
            }
            if (!Schema::hasColumn('guests', 'ver_code')) {
                $table->string('ver_code')->nullable();
            }
            if (!Schema::hasColumn('guests', 'ver_code_send_at')) {
                $table->timestamp('ver_code_send_at')->nullable();
            }
            if (!Schema::hasColumn('guests', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }
            if (!Schema::hasColumn('guests', 'kyc_data')) {
                $table->text('kyc_data')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Non-destructive
    }
};
