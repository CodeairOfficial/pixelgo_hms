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
        Schema::create('changelog_views', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('changelog_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('user_type', ['admin', 'owner']); // admin or vendor/owner
            $table->boolean('popup_viewed')->default(false);
            $table->boolean('full_changelog_viewed')->default(false);
            $table->timestamp('first_viewed_at')->nullable();
            $table->timestamp('last_viewed_at')->nullable();
            $table->timestamps();

            $table->unique(['changelog_id', 'user_id', 'user_type']);
            $table->index(['user_id', 'user_type']);
            $table->index(['changelog_id', 'popup_viewed']);
            
            $table->foreign('changelog_id')->references('id')->on('changelogs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('changelog_views');
    }
};