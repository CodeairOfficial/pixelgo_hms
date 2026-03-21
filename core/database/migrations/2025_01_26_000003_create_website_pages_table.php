<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_pages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id');
            
            $table->string('title');
            $table->string('slug')->index();
            $table->longText('content')->nullable();
            $table->enum('template_type', ['standard', 'testimonials', 'gallery', 'faq', 'blog'])->default('standard');
            
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('seo_keywords')->nullable();
            
            $table->string('featured_image')->nullable();
            $table->boolean('display_in_menu')->default(true);
            $table->integer('menu_position')->nullable();
            
            $table->boolean('is_published')->default(false);
            $table->timestamp('publish_date')->nullable();
            $table->integer('views_count')->default(0);
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->unique(['owner_id', 'hotel_id', 'slug']);
            $table->index(['is_published']);
            $table->index(['hotel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_pages');
    }
};