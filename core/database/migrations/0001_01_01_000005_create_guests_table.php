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
        // Merged 2026-11-28: guests is already created earlier in
        // the chain by database/migrations/0001_01_01_000002a_create_guests_table.php. Skip so a fresh install does not
        // fail on a duplicate create. Live databases already
        // ran this migration, so this never executes there.
        if (Schema::hasTable('guests')) {
            return;
        }
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 100)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('id_proof_type', 50)->nullable();
            $table->string('id_proof_number', 100)->nullable();
            $table->string('id_proof_front_image', 255)->nullable();
            $table->string('id_proof_back_image', 255)->nullable();
            $table->timestamp('id_proof_scanned_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};