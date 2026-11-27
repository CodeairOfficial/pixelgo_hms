<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `pages`.
 *
 * No migration in the repo ever created it, yet the whole public site
 * runs through it: SiteController::index/pages queries
 * Page::where('tempname', activeTemplate())->where('slug', ...) and
 * renders $page->secs, and the admin PageBuilder creates/updates rows
 * (tempname, name, slug, secs as JSON). seo_content is cast to object
 * on the Page model.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pages')) {
            return;
        }

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('tempname');
            $table->string('name');
            $table->string('slug');
            $table->longText('secs')->nullable();
            $table->text('seo_content')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
