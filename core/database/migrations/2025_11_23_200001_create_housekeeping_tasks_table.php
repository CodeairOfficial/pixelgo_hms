<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('housekeeping_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id');
            $table->unsignedBigInteger('room_id')->nullable();
            $table->string('title');
            $table->enum('status', ['pending','in_progress','completed'])->default('pending');
            $table->enum('priority', ['low','medium','high'])->default('medium');
            $table->timestamp('scheduled_at')->nullable();
            $table->unsignedBigInteger('assigned_staff_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['owner_id','hotel_id','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('housekeeping_tasks');
    }
};

