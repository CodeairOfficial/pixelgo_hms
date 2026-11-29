<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Merged 2026-11-28: hotels is already created earlier in
        // the chain by database/migrations/2025_01_15_000010_create_hotels_table.php. Skip so a fresh install does not
        // fail on a duplicate create. Live databases already
        // ran this migration, so this never executes there.
        if (Schema::hasTable('hotels')) {
            return;
        }
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->string('name');
            $table->string('slug')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
            $table->boolean('is_default')->default(true);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->index(['owner_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};

