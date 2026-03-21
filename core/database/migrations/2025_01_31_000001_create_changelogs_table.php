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
        Schema::create('changelogs', function (Blueprint $table) {
            $table->id();
            $table->string('version', 20)->unique();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->json('features_added')->nullable();
            $table->json('features_fixed')->nullable();
            $table->json('features_improved')->nullable();
            $table->json('technical_details')->nullable();
            $table->json('impact_details')->nullable();
            $table->enum('type', ['major', 'minor', 'patch', 'hotfix'])->default('minor');
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->boolean('show_popup')->default(true);
            $table->boolean('is_critical')->default(false);
            $table->date('release_date');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['version', 'status']);
            $table->index(['release_date', 'status']);
            $table->index(['show_popup', 'status']);
            
            $table->foreign('created_by')->references('id')->on('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('changelogs');
    }
};