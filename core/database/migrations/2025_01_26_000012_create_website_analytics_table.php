<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_analytics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id');
            
            $table->date('date');
            $table->string('page_url')->nullable();
            
            $table->integer('page_views')->default(0);
            $table->integer('unique_visitors')->default(0);
            $table->decimal('bounce_rate', 5, 2)->nullable();
            $table->integer('avg_session_duration')->nullable();
            
            $table->integer('bookings_initiated')->default(0);
            $table->integer('bookings_completed')->default(0);
            
            $table->timestamps();
            
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->unique(['owner_id', 'hotel_id', 'date', 'page_url']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_analytics');
    }
};