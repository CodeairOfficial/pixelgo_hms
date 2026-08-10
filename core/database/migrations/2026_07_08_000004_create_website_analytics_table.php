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
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('website_analytics');
    }
};
