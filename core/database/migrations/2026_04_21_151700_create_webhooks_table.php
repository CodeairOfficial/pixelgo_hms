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
        Schema::create('webhooks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->string('name');
            $table->string('url');
            $table->json('events')->nullable(); // Array of events to listen for
            $table->string('secret')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('timeout')->default(30); // seconds
            $table->integer('retry_count')->default(3);
            $table->json('headers')->nullable(); // Custom headers
            $table->string('content_type')->default('application/json');
            $table->string('method')->default('POST');
            $table->boolean('verify_ssl')->default(true);
            $table->json('filters')->nullable(); // Additional filters for events
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->index(['owner_id', 'is_active']);
            $table->index(['owner_id', 'created_at']);
        });

        Schema::create('webhook_deliveries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('webhook_id');
            $table->string('event');
            $table->json('payload');
            $table->integer('response_status')->nullable();
            $table->text('response_body')->nullable();
            $table->json('response_headers')->nullable();
            $table->boolean('is_successful')->default(false);
            $table->integer('attempt')->default(1);
            $table->text('error_message')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->foreign('webhook_id')->references('id')->on('webhooks')->onDelete('cascade');
            $table->index(['webhook_id', 'created_at']);
            $table->index(['event', 'created_at']);
            $table->index(['is_successful', 'created_at']);
        });

        Schema::create('webhook_event_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event');
            $table->json('payload');
            $table->json('context')->nullable(); // Additional context data
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable(); // User who triggered the event
            $table->string('source')->nullable(); // Source of the event (booking, payment, etc.)
            $table->string('entity_type')->nullable(); // Type of entity (Booking, Payment, etc.)
            $table->unsignedBigInteger('entity_id')->nullable(); // ID of the entity
            $table->timestamps();

            $table->index(['event', 'created_at']);
            $table->index(['owner_id', 'created_at']);
            $table->index(['source', 'created_at']);
            $table->index(['entity_type', 'entity_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_event_logs');
        Schema::dropIfExists('webhook_deliveries');
        Schema::dropIfExists('webhooks');
    }
};