<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('slider_images')) {
            Schema::table('slider_images', function (Blueprint $table) {
                if (!Schema::hasColumn('slider_images', 'video')) {
                    $table->string('video')->nullable()->after('image');
                }
            });
        }

        if (Schema::hasTable('website_sliders')) {
            Schema::table('website_sliders', function (Blueprint $table) {
                if (!Schema::hasColumn('website_sliders', 'title')) {
                    $table->string('title')->nullable()->after('name');
                }
                if (!Schema::hasColumn('website_sliders', 'subtitle')) {
                    $table->string('subtitle')->nullable()->after('title');
                }
                if (!Schema::hasColumn('website_sliders', 'description')) {
                    $table->text('description')->nullable()->after('subtitle');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('slider_images', function (Blueprint $table) {
            if (Schema::hasColumn('slider_images', 'video')) {
                $table->dropColumn('video');
            }
        });

        Schema::table('website_sliders', function (Blueprint $table) {
             if (Schema::hasColumn('website_sliders', 'title')) {
                $table->dropColumn('title');
            }
            if (Schema::hasColumn('website_sliders', 'subtitle')) {
                $table->dropColumn('subtitle');
            }
            if (Schema::hasColumn('website_sliders', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
