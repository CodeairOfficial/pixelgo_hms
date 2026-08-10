<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema:: create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id');
            
            $table->string('guest_name');
            $table->string('guest_email')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            
            $table->decimal('rating', 2, 1);
            $table->string('title')->nullable();
            $table->longText('review_text');
            
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_approved')->default(false);
            
            $table->boolean('featured')->default(false);
            $table->integer('featured_position')->nullable();
            
            $table->longText('response_text')->nullable();
            $table->timestamp('responded_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('set null');
            $table->index(['hotel_id', 'is_approved']);
            $table->index(['rating']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};