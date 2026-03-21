<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_websites', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id');
            
            // Domain Configuration
            $table->enum('domain_type', ['subdomain', 'custom', 'path'])->default('subdomain');
            $table->string('subdomain')->nullable()->unique();
            $table->string('custom_domain')->nullable()->unique();
            $table->string('cname_record')->nullable();
            $table->boolean('is_domain_verified')->default(false);
            
            // Branding
            $table->string('logo_image')->nullable();
            $table->string('favicon')->nullable();
            $table->string('primary_color', 7)->default('#007bff');
            $table->string('secondary_color', 7)->default('#6c757d');
            $table->string('accent_color', 7)->default('#28a745');
            $table->string('background_color', 7)->default('#ffffff');
            $table->string('text_color', 7)->default('#333333');
            $table->longText('custom_css')->nullable();
            $table->longText('custom_js')->nullable();
            
            // SEO
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->string('og_image')->nullable();
            
            // Settings
            $table->boolean('is_active')->default(true);
            $table->boolean('allow_guest_booking')->default(true);
            $table->boolean('require_guest_login')->default(false);
            $table->boolean('enable_testimonials')->default(true);
            $table->boolean('enable_blog')->default(false);
            $table->boolean('enable_chat')->default(true);
            
            // Analytics
            $table->string('google_analytics_id')->nullable();
            $table->string('google_tag_manager_id')->nullable();
            $table->string('facebook_pixel_id')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->index(['owner_id', 'hotel_id']);
            $table->index(['subdomain']);
            $table->index(['custom_domain']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_websites');
    }
};