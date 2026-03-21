<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema:: create('website_sliders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id');
            
            $table->string('name');
            $table->enum('slider_type', ['homepage', 'gallery', 'features'])->default('homepage');
            
            $table->integer('position')->default(0);
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->index(['hotel_id', 'slider_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_sliders');
    }
};