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
        Schema::create('kyc_webhook_deliveries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kyc_webhook_id');
            $table->unsignedBigInteger('guest_id');
            $table->string('event_type');
            $table->json('payload'); // The webhook payload
            $table->integer('response_status')->nullable();
            $table->text('response_body')->nullable();
            $table->json('response_headers')->nullable();
            $table->timestamp('delivery_time')->nullable();
            $table->integer('attempt_count')->default(0);
            $table->boolean('is_successful')->default(false);
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->foreign('kyc_webhook_id')->references('id')->on('kyc_webhooks')->onDelete('cascade');
            $table->foreign('guest_id')->references('id')->on('guests')->onDelete('cascade');
            
            $table->index(['kyc_webhook_id', 'created_at']);
            $table->index(['guest_id', 'event_type']);
            $table->index(['is_successful', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kyc_webhook_deliveries');
    }
};