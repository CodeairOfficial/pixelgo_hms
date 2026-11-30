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
        if (Schema::hasTable('website_sliders')) {
            Schema::table('website_sliders', function (Blueprint $table) {
                if (!Schema::hasColumn('website_sliders', 'effect')) {
                    $table->string('effect')->default('slide')->after('slider_type');
                }
                if (!Schema::hasColumn('website_sliders', 'transition_time')) {
                    $table->integer('transition_time')->default(5000)->after('effect');
                }
            });
        }

        if (Schema::hasTable('slider_images')) {
            Schema::table('slider_images', function (Blueprint $table) {
                if (!Schema::hasColumn('slider_images', 'title')) {
                    $table->string('title')->nullable()->after('image');
                }
                if (!Schema::hasColumn('slider_images', 'description')) {
                    $table->text('description')->nullable()->after('title');
                }
                if (!Schema::hasColumn('slider_images', 'cta_button_text')) {
                    $table->string('cta_button_text')->nullable()->after('description');
                }
                if (!Schema::hasColumn('slider_images', 'cta_button_url')) {
                    $table->string('cta_button_url')->nullable()->after('cta_button_text');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('website_sliders', function (Blueprint $table) {
            if (Schema::hasColumn('website_sliders', 'effect')) {
                $table->dropColumn('effect');
            }
            if (Schema::hasColumn('website_sliders', 'transition_time')) {
                $table->dropColumn('transition_time');
            }
        });

        Schema::table('slider_images', function (Blueprint $table) {
             if (Schema::hasColumn('slider_images', 'title')) {
                $table->dropColumn('title');
            }
            if (Schema::hasColumn('slider_images', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('slider_images', 'cta_button_text')) {
                $table->dropColumn('cta_button_text');
            }
            if (Schema::hasColumn('slider_images', 'cta_button_url')) {
                $table->dropColumn('cta_button_url');
            }
        });
    }
};
