<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `frontends`.
 *
 * No migration in the repo ever created it, yet the app reads it on
 * nearly every request: AppServiceProvider and SeoService load
 * Frontend::where('data_keys', 'seo.data'), helpers load content by
 * tempname + data_keys, SiteController loads policy pages by slug +
 * data_keys, and the SitemapController reads updated_at per data_keys.
 * Columns are taken from the Frontend model (data_values and
 * seo_content cast to object) and those usages.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('frontends')) {
            return;
        }

        Schema::create('frontends', function (Blueprint $table) {
            $table->id();
            $table->string('tempname')->nullable();
            $table->string('data_keys');
            $table->text('data_values')->nullable();
            $table->string('slug')->nullable();
            $table->text('seo_content')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frontends');
    }
};
