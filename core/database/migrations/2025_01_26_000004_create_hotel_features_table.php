<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotel_features', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id');
            
            $table->string('name');
            $table->string('icon')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            
            $table->string('category')->comment('room, facility, service');
            $table->integer('position')->default(0);
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->index(['hotel_id']);
            $table->index(['category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_features');
    }
};