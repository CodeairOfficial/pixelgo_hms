<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cleaning_workflows')) { return; }
        Schema::create('cleaning_workflows', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id');
            $table->string('name');
            $table->json('steps')->nullable();
            $table->enum('status', ['active','inactive'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['owner_id','hotel_id','status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cleaning_workflows');
    }
};
