<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slider_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('slider_id');
            
            $table->string('image');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('cta_button_text')->nullable();
            $table->string('cta_button_url')->nullable();
            
            $table->integer('position')->default(0);
            $table->string('alt_text')->nullable();
            
            $table->timestamps();
            
            $table->foreign('slider_id')->references('id')->on('website_sliders')->onDelete('cascade');
            $table->index(['position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slider_images');
    }
};