<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Duplicate of 2025_11_23_200004 with identical columns.
        if (Schema::hasTable('system_backups')) {
            return;
        }
        Schema::create('system_backups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id')->nullable();
            $table->string('path');
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->index(['owner_id', 'hotel_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_backups');
    }
};

