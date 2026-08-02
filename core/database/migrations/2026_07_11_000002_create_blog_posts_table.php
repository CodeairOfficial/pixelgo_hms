<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blog_posts')) {
            Schema::create('blog_posts', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('excerpt')->nullable();
                $table->longText('content_md')->nullable();
                $table->longText('content_html')->nullable();
                $table->string('cover_image')->nullable();
                $table->string('author_name')->default('PixelGo Engineering');
                $table->string('author_role')->default('Hospitality SaaS & AI Architecture Team');
                $table->string('author_avatar')->nullable();
                $table->string('category')->default('SaaS Insights');
                $table->text('tags')->nullable();
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->text('meta_keywords')->nullable();
                $table->integer('reading_time_minutes')->default(4);
                $table->boolean('is_published')->default(true)->index();
                $table->timestamp('published_at')->nullable()->index();
                $table->unsignedBigInteger('views')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
