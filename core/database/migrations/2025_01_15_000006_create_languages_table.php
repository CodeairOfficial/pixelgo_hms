<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `languages`.
 *
 * No migration in the repo ever created this table, yet the app queries it
 * on every request (LanguageMiddleware / getDefaultLang() selects the
 * default language). Live must have had it created outside migrations.
 * Columns are taken from Admin/LanguageController (name, code, is_default,
 * image upload).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('languages')) {
            return;
        }

        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 20)->unique();
            $table->string('image', 255)->nullable();
            $table->tinyInteger('is_default')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};
