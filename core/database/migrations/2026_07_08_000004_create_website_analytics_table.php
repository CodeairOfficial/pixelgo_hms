<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('website_analytics')) {
            Schema::create('website_analytics', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('website_id');
                $table->string('module_type', 50)->nullable();
                $table->string('page_url')->nullable();
                $table->string('visitor_ip', 45)->nullable();
                $table->string('user_agent')->nullable();
                $table->string('referrer')->nullable();
                $table->string('country')->nullable();
                $table->string('device_type', 20)->nullable()->comment('desktop|tablet|mobile');
                $table->timestamp('visited_at')->useCurrent();

                $table->foreign('website_id')->references('id')->on('vendor_websites')->onDelete('cascade');
                $table->index(['website_id', 'module_type']);
                $table->index('visited_at');
            });
        } else {
            // The first create (2025_01_26_000012) already built the table
            // with aggregate columns, but the WebsiteAnalytic model uses
            // this per-visit schema. Add only the missing columns.
            Schema::table('website_analytics', function (Blueprint $table) {
                if (!Schema::hasColumn('website_analytics', 'website_id')) {
                    $table->unsignedBigInteger('website_id')->nullable()->after('id');
                    $table->foreign('website_id')->references('id')->on('vendor_websites')->onDelete('cascade');
                }
                if (!Schema::hasColumn('website_analytics', 'module_type')) {
                    $table->string('module_type', 50)->nullable()->after('website_id');
                }
                if (!Schema::hasColumn('website_analytics', 'page_url')) {
                    $table->string('page_url')->nullable()->after('module_type');
                }
                if (!Schema::hasColumn('website_analytics', 'visitor_ip')) {
                    $table->string('visitor_ip', 45)->nullable()->after('page_url');
                }
                if (!Schema::hasColumn('website_analytics', 'user_agent')) {
                    $table->string('user_agent')->nullable()->after('visitor_ip');
                }
                if (!Schema::hasColumn('website_analytics', 'referrer')) {
                    $table->string('referrer')->nullable()->after('user_agent');
                }
                if (!Schema::hasColumn('website_analytics', 'country')) {
                    $table->string('country')->nullable()->after('referrer');
                }
                if (!Schema::hasColumn('website_analytics', 'device_type')) {
                    $table->string('device_type', 20)->nullable()->after('country');
                }
                if (!Schema::hasColumn('website_analytics', 'visited_at')) {
                    $table->timestamp('visited_at')->nullable()->after('device_type');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('website_analytics');
    }
};
