<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_wishlist', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('guest_account_id');
            $table->unsignedBigInteger('hotel_id');

            $table->timestamp('added_at')->useCurrent();

            $table->foreign('guest_account_id')->references('id')->on('guest_accounts')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->unique(['guest_account_id', 'hotel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_wishlist');
    }
};