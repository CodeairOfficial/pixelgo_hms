<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vendor_website_modules')) {
            Schema::create('vendor_website_modules', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('website_id');
                $table->string('module', 50)->comment('hotel|restaurant|bar|banquet|resort');
                $table->unsignedBigInteger('hotel_id')->nullable()->comment('Primary hotel for this module section');
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->string('section_name')->nullable()->comment('Custom display name for this module section');
                $table->string('section_slug')->nullable()->comment('URL slug for this module section');
                $table->text('section_description')->nullable();
                $table->string('hero_image')->nullable();
                $table->json('settings')->nullable()->comment('Module-specific settings JSON');
                $table->timestamps();

                $table->foreign('website_id')->references('id')->on('vendor_websites')->onDelete('cascade');
                $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('set null');
                $table->unique(['website_id', 'module']);
                $table->index(['website_id', 'module']);
            });
        }

        if (!Schema::hasTable('vendor_website_module_outlets')) {
            Schema::create('vendor_website_module_outlets', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('website_module_id');
                $table->unsignedBigInteger('outlet_id');
                $table->boolean('is_primary')->default(false);
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->foreign('website_module_id')->references('id')->on('vendor_website_modules')->onDelete('cascade');
                $table->foreign('outlet_id')->references('id')->on('business_outlets')->onDelete('cascade');
                $table->unique(['website_module_id', 'outlet_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_website_module_outlets');
        Schema::dropIfExists('vendor_website_modules');
    }
};
