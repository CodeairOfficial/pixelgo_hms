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
        // Merged 2026-11-28: system_alerts is already created earlier in
        // the chain by database/migrations/2026_11_27_000005_create_system_alerts_table.php. Skip so a fresh install does not
        // fail on a duplicate create. Live databases already
        // ran this migration, so this never executes there.
        if (Schema::hasTable('system_alerts')) {
            return;
        }
        Schema::create('system_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('system')->index(); // system, database, application, security
            $table->enum('severity', ['CRITICAL', 'WARNING', 'INFO'])->default('INFO')->index();
            $table->string('title');
            $table->text('message');
            $table->string('category')->default('general')->index(); // database_performance, security, backup, etc.
            $table->json('metadata')->nullable(); // Additional alert data in JSON format
            $table->boolean('resolved')->default(false)->index();
            $table->timestamp('resolved_at')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable()->index();
            $table->boolean('acknowledged')->default(false)->index();
            $table->timestamp('acknowledged_at')->nullable();
            $table->unsignedBigInteger('acknowledged_by')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();

            // Indexes for common queries
            $table->index(['resolved', 'severity']);
            $table->index(['type', 'category']);
            $table->index(['created_at', 'severity']);
            $table->index(['acknowledged', 'resolved']);
        });

        // Add foreign key constraints if needed
        Schema::table('system_alerts', function (Blueprint $table) {
            $table->foreign('resolved_by')->references('id')->on('admins')->onDelete('set null');
            $table->foreign('acknowledged_by')->references('id')->on('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_alerts');
    }
};