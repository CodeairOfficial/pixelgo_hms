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
        if (!Schema::hasTable('recommendation_models')) {
            Schema::create('recommendation_models', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('type', 50); // upselling, cross_selling, personalized, predictive
                $table->string('target_entity', 50); // booking, guest, room, restaurant_order
                $table->json('configuration')->nullable(); // Model configuration parameters
                $table->decimal('accuracy_score', 5, 2)->nullable(); // Model accuracy score
                $table->integer('training_samples')->default(0);
                $table->timestamp('last_trained_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['type', 'is_active']);
                $table->index(['target_entity', 'is_active']);
            });
        }

        if (!Schema::hasTable('recommendations')) {
            Schema::create('recommendations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('model_id')->nullable();
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->unsignedBigInteger('target_id')->nullable(); // booking_id, guest_id, etc.
                $table->string('target_type', 50); // booking, guest, room, restaurant_order
                $table->string('recommendation_type', 50); // room_upgrade, extra_service, package, loyalty_offer
                $table->string('title', 255);
                $table->text('description')->nullable();
                $table->json('items')->nullable(); // Recommended items with details
                $table->decimal('expected_revenue', 28, 8)->nullable();
                $table->decimal('confidence_score', 5, 2); // 0-100 confidence score
                $table->integer('priority')->default(1); // 1-10 priority
                $table->json('trigger_conditions')->nullable(); // Conditions that triggered this recommendation
                $table->timestamp('displayed_at')->nullable();
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['owner_id', 'target_type', 'target_id']);
                $table->index(['recommendation_type', 'confidence_score']);
                $table->index(['owner_id', 'created_at']);
                $table->index(['expires_at', 'is_active']);
                $table->foreign('model_id')->references('id')->on('recommendation_models')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('recommendation_feedback')) {
            Schema::create('recommendation_feedback', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('recommendation_id');
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->unsignedBigInteger('staff_id')->nullable();
                $table->string('action', 50); // viewed, clicked, accepted, rejected, purchased, ignored
                $table->decimal('revenue_generated', 28, 8)->nullable();
                $table->text('feedback_notes')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['recommendation_id', 'action']);
                $table->index(['owner_id', 'created_at']);
                $table->foreign('recommendation_id')->references('id')->on('recommendations')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('recommendation_training_data')) {
            Schema::create('recommendation_training_data', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('model_id')->nullable();
                $table->json('features'); // Input features for training
                $table->json('labels')->nullable(); // Expected output/labels
                $table->json('prediction')->nullable(); // Model prediction
                $table->decimal('accuracy', 5, 2)->nullable();
                $table->string('data_source', 100); // booking_history, guest_profile, market_data
                $table->timestamp('collected_at');
                $table->boolean('is_training_data')->default(true);
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['model_id', 'data_source']);
                $table->index(['collected_at', 'is_training_data']);
                $table->foreign('model_id')->references('id')->on('recommendation_models')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('upselling_opportunities')) {
            Schema::create('upselling_opportunities', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->nullable();
                $table->unsignedBigInteger('guest_id')->nullable();
                $table->unsignedBigInteger('room_id')->nullable();
                $table->string('opportunity_type', 50); // room_upgrade, late_checkout, extra_service, package
                $table->string('title', 255);
                $table->text('description')->nullable();
                $table->json('suggested_items')->nullable();
                $table->decimal('current_value', 28, 8);
                $table->decimal('potential_value', 28, 8);
                $table->decimal('upsell_value', 28, 8); // potential_value - current_value
                $table->decimal('success_probability', 5, 2); // 0-100 probability
                $table->string('trigger_event', 100)->nullable(); // check_in, booking_confirmation, mid_stay, check_out
                $table->timestamp('triggered_at')->nullable();
                $table->timestamp('presented_at')->nullable();
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['booking_id', 'opportunity_type']);
                $table->index(['guest_id', 'success_probability']);
                $table->index(['room_id', 'is_active']);
                $table->index(['trigger_event', 'triggered_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('upselling_opportunities');
        Schema::dropIfExists('recommendation_training_data');
        Schema::dropIfExists('recommendation_feedback');
        Schema::dropIfExists('recommendations');
        Schema::dropIfExists('recommendation_models');
    }
};