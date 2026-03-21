<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id');
            
            $table->string('firstname');
            $table->string('lastname')->nullable();
            $table->string('email')->index();
            $table->string('phone', 20)->nullable();
            $table->string('password');
            $table->text('bio')->nullable();
            $table->string('profile_image')->nullable();
            
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->unique(['hotel_id', 'email']);
            $table->index(['owner_id', 'hotel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_accounts');
    }
};