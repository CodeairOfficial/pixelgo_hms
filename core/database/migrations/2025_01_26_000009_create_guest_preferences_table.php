<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_preferences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('guest_account_id');
            
            $table->string('preferred_room_type')->nullable();
            $table->string('preferred_floor')->nullable();
            $table->text('dietary_restrictions')->nullable();
            $table->text('special_requests')->nullable();
            
            $table->boolean('receive_promotional_emails')->default(true);
            $table->boolean('receive_booking_updates')->default(true);
            $table->boolean('receive_loyalty_updates')->default(true);
            
            $table->timestamps();
            
            $table->foreign('guest_account_id')->references('id')->on('guest_accounts')->onDelete('cascade');
            $table->unique('guest_account_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_preferences');
    }
};