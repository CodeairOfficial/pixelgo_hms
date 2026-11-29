<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Audit S5 (2026-11-18) schema reconciliation.
 *
 * The deep audit found the live schema behind the code in three ways:
 *  (a) base/guard-skipped migrations defined columns the live tables never
 *      got (D2: users/owners KYC columns, housekeeping columns, ...);
 *  (b) whole feature code (recommendations, upselling, feedback, training
 *      data) was written against columns its tables never had (A1/A2/B1/
 *      B2/E2) — the code is one coherent feature set, the tables were
 *      created with a mismatched shape, so the columns are added here;
 *  (c) tables the code writes that were dropped or never created
 *      (A3 system_alerts, C15/C16 pivots).
 *
 * Every addition is guarded by hasTable/hasColumn so the migration is a
 * no-op where the column already exists (fresh installs included).
 * Columns NOT added here, deliberately (see the fix report):
 *  - website_analytics per-visit columns: the live table is the aggregate
 *    shape and WebsiteBuilderController already reads it that way; the
 *    model is remapped to it instead.
 *  - roles.permissions: superseded by the role_permission pivot below.
 *  - digital_keys user_id/key_code/status/activated_at/expires_at: no code
 *    reads them and DigitalKey documents booking/room/guest keying; only
 *    booked_room_id (live bookedRoom() relation) is added.
 */
return new class extends Migration
{
    public function up(): void
    {
        // (a) D2 — users: base migration defined these, live table lacks them.
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'email_verified_at')) $table->timestamp('email_verified_at')->nullable();
            if (!Schema::hasColumn('users', 'kyc_status')) $table->tinyInteger('kyc_status')->default(0);
            if (!Schema::hasColumn('users', 'ts')) $table->tinyInteger('ts')->default(0);
            if (!Schema::hasColumn('users', 'tv')) $table->tinyInteger('tv')->default(1);
            if (!Schema::hasColumn('users', 'kyc_data')) $table->text('kyc_data')->nullable();
            if (!Schema::hasColumn('users', 'kyc_rejection_reason')) $table->string('kyc_rejection_reason', 255)->nullable();
            // E5 — verification/KYC saves.
            if (!Schema::hasColumn('users', 'kyc_verified_at')) $table->timestamp('kyc_verified_at')->nullable();
            if (!Schema::hasColumn('users', 'kyc_remark')) $table->string('kyc_remark', 500)->nullable();
            if (!Schema::hasColumn('users', 'kyc_submitted_at')) $table->timestamp('kyc_submitted_at')->nullable();
        });

        // (a) D2 — owners: base migration defined these, live table lacks them.
        Schema::table('owners', function (Blueprint $table) {
            if (!Schema::hasColumn('owners', 'email_verified_at')) $table->timestamp('email_verified_at')->nullable();
            if (!Schema::hasColumn('owners', 'country_name')) $table->string('country_name', 80)->nullable();
            if (!Schema::hasColumn('owners', 'city')) $table->string('city', 50)->nullable();
            if (!Schema::hasColumn('owners', 'state')) $table->string('state', 50)->nullable();
            if (!Schema::hasColumn('owners', 'zip')) $table->string('zip', 10)->nullable();
            if (!Schema::hasColumn('owners', 'ev')) $table->tinyInteger('ev')->default(0);
            if (!Schema::hasColumn('owners', 'sv')) $table->tinyInteger('sv')->default(0);
            if (!Schema::hasColumn('owners', 'kyc_data')) $table->text('kyc_data')->nullable();
            if (!Schema::hasColumn('owners', 'kyc_rejection_reason')) $table->string('kyc_rejection_reason', 255)->nullable();
            // E5 — verification saves.
            if (!Schema::hasColumn('owners', 'verification_status')) $table->string('verification_status')->nullable();
            if (!Schema::hasColumn('owners', 'verification_remark')) $table->string('verification_remark', 500)->nullable();
            if (!Schema::hasColumn('owners', 'verified_at')) $table->timestamp('verified_at')->nullable();
        });

        // D2 — bookings.total_room (base migration) + E8 late_checkout_charge
        // (ReportController sums it; processLateCheckout computes it).
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'total_room')) $table->integer('total_room')->nullable();
            if (!Schema::hasColumn('bookings', 'late_checkout_charge')) $table->decimal('late_checkout_charge', 12, 2)->nullable();
        });

        // D2 — room_types columns from the base migration.
        Schema::table('room_types', function (Blueprint $table) {
            if (!Schema::hasColumn('room_types', 'image')) $table->string('image', 255)->nullable();
            if (!Schema::hasColumn('room_types', 'minimum_monthly_days')) $table->integer('minimum_monthly_days')->default(30);
            if (!Schema::hasColumn('room_types', 'monthly_discount_percentage')) $table->decimal('monthly_discount_percentage', 5, 2)->default(0);
        });

        // D2 — amenities/facilities columns from the base migrations
        // (live tables use title/image instead; these restore the defined shape).
        Schema::table('amenities', function (Blueprint $table) {
            if (!Schema::hasColumn('amenities', 'name')) $table->string('name', 40)->nullable();
            if (!Schema::hasColumn('amenities', 'icon')) $table->string('icon', 255)->nullable();
        });
        Schema::table('facilities', function (Blueprint $table) {
            if (!Schema::hasColumn('facilities', 'icon')) $table->string('icon', 255)->nullable();
        });

        // D2 — housekeeping_tasks columns (guarded create skipped them) + E3 completed_at.
        Schema::table('housekeeping_tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('housekeeping_tasks', 'instructions')) $table->text('instructions')->nullable();
            if (!Schema::hasColumn('housekeeping_tasks', 'scheduled_for')) $table->timestamp('scheduled_for')->nullable();
            if (!Schema::hasColumn('housekeeping_tasks', 'created_by')) $table->unsignedBigInteger('created_by')->nullable();
            if (!Schema::hasColumn('housekeeping_tasks', 'completed_at')) $table->timestamp('completed_at')->nullable();
        });

        // D2 — business_documents.owner_id (live table has vendor_id instead).
        Schema::table('business_documents', function (Blueprint $table) {
            if (!Schema::hasColumn('business_documents', 'owner_id')) $table->unsignedBigInteger('owner_id')->nullable();
        });

        // (b) Recommendations feature set — the code's columns (see header).
        Schema::table('recommendations', function (Blueprint $table) {
            if (!Schema::hasColumn('recommendations', 'is_active')) $table->boolean('is_active')->default(true);
            if (!Schema::hasColumn('recommendations', 'user_id')) $table->unsignedBigInteger('user_id')->nullable();
            if (!Schema::hasColumn('recommendations', 'target_entity_id')) $table->unsignedBigInteger('target_entity_id')->nullable();
            if (!Schema::hasColumn('recommendations', 'target_entity_type')) $table->string('target_entity_type')->nullable();
            if (!Schema::hasColumn('recommendations', 'score')) $table->decimal('score', 10, 4)->nullable();
            if (!Schema::hasColumn('recommendations', 'confidence')) $table->decimal('confidence', 10, 4)->nullable();
            if (!Schema::hasColumn('recommendations', 'reasoning')) $table->json('reasoning')->nullable();
            if (!Schema::hasColumn('recommendations', 'presented_at')) $table->timestamp('presented_at')->nullable();
            if (!Schema::hasColumn('recommendations', 'clicked_at')) $table->timestamp('clicked_at')->nullable();
            if (!Schema::hasColumn('recommendations', 'converted_at')) $table->timestamp('converted_at')->nullable();
            if (!Schema::hasColumn('recommendations', 'status')) $table->string('status')->default('active');
        });

        Schema::table('recommendation_feedback', function (Blueprint $table) {
            if (!Schema::hasColumn('recommendation_feedback', 'user_id')) $table->unsignedBigInteger('user_id')->nullable();
            if (!Schema::hasColumn('recommendation_feedback', 'feedback_type')) $table->string('feedback_type')->nullable();
            if (!Schema::hasColumn('recommendation_feedback', 'rating')) $table->integer('rating')->nullable();
            if (!Schema::hasColumn('recommendation_feedback', 'comments')) $table->text('comments')->nullable();
            if (!Schema::hasColumn('recommendation_feedback', 'is_helpful')) $table->boolean('is_helpful')->nullable();
        });

        Schema::table('recommendation_training_data', function (Blueprint $table) {
            if (!Schema::hasColumn('recommendation_training_data', 'user_id')) $table->unsignedBigInteger('user_id')->nullable();
            if (!Schema::hasColumn('recommendation_training_data', 'entity_id')) $table->unsignedBigInteger('entity_id')->nullable();
            if (!Schema::hasColumn('recommendation_training_data', 'entity_type')) $table->string('entity_type')->nullable();
            if (!Schema::hasColumn('recommendation_training_data', 'label')) $table->string('label')->nullable();
            if (!Schema::hasColumn('recommendation_training_data', 'weight')) $table->decimal('weight', 8, 3)->nullable();
            if (!Schema::hasColumn('recommendation_training_data', 'source')) $table->string('source')->nullable();
            if (!Schema::hasColumn('recommendation_training_data', 'used_in_training')) $table->boolean('used_in_training')->default(false);
        });

        Schema::table('upselling_opportunities', function (Blueprint $table) {
            if (!Schema::hasColumn('upselling_opportunities', 'recommendation_id')) $table->unsignedBigInteger('recommendation_id')->nullable();
            if (!Schema::hasColumn('upselling_opportunities', 'user_id')) $table->unsignedBigInteger('user_id')->nullable();
            if (!Schema::hasColumn('upselling_opportunities', 'base_product_id')) $table->unsignedBigInteger('base_product_id')->nullable();
            if (!Schema::hasColumn('upselling_opportunities', 'upsell_product_id')) $table->unsignedBigInteger('upsell_product_id')->nullable();
            if (!Schema::hasColumn('upselling_opportunities', 'base_amount')) $table->decimal('base_amount', 12, 2)->nullable();
            if (!Schema::hasColumn('upselling_opportunities', 'upsell_amount')) $table->decimal('upsell_amount', 12, 2)->nullable();
            if (!Schema::hasColumn('upselling_opportunities', 'potential_revenue')) $table->decimal('potential_revenue', 12, 2)->nullable();
            if (!Schema::hasColumn('upselling_opportunities', 'status')) $table->string('status')->default('active');
            if (!Schema::hasColumn('upselling_opportunities', 'reasoning')) $table->json('reasoning')->nullable();
        });

        // D2 — digital_keys.booked_room_id only (live bookedRoom() relation);
        // the competing guarded create's other columns are unused — see header.
        Schema::table('digital_keys', function (Blueprint $table) {
            if (!Schema::hasColumn('digital_keys', 'booked_room_id')) $table->unsignedBigInteger('booked_room_id')->nullable();
        });

        // D2 — newsletter_subscribers columns (guarded create skipped them).
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            if (!Schema::hasColumn('newsletter_subscribers', 'business_model')) $table->string('business_model')->default('hotel');
            if (!Schema::hasColumn('newsletter_subscribers', 'subscription_source')) $table->string('subscription_source')->default('footer_widget');
            if (!Schema::hasColumn('newsletter_subscribers', 'status')) $table->string('status')->default('subscribed');
        });

        // E5 — hotels verification saves.
        Schema::table('hotels', function (Blueprint $table) {
            if (!Schema::hasColumn('hotels', 'verification_status')) $table->string('verification_status')->nullable();
            if (!Schema::hasColumn('hotels', 'verification_remark')) $table->string('verification_remark', 500)->nullable();
            if (!Schema::hasColumn('hotels', 'verified_at')) $table->timestamp('verified_at')->nullable();
        });

        // E4 — PWA settings save: general_settings lacks all 12 columns.
        Schema::table('general_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('general_settings', 'pwa_app_name')) $table->string('pwa_app_name', 100)->nullable();
            if (!Schema::hasColumn('general_settings', 'pwa_short_name')) $table->string('pwa_short_name', 40)->nullable();
            if (!Schema::hasColumn('general_settings', 'pwa_description')) $table->string('pwa_description', 255)->nullable();
            if (!Schema::hasColumn('general_settings', 'pwa_theme_color')) $table->string('pwa_theme_color', 20)->nullable();
            if (!Schema::hasColumn('general_settings', 'pwa_bg_color')) $table->string('pwa_bg_color', 20)->nullable();
            if (!Schema::hasColumn('general_settings', 'pwa_install_prompt')) $table->boolean('pwa_install_prompt')->default(false);
            if (!Schema::hasColumn('general_settings', 'pwa_fcm_apiKey')) $table->string('pwa_fcm_apiKey', 255)->nullable();
            if (!Schema::hasColumn('general_settings', 'pwa_fcm_projectId')) $table->string('pwa_fcm_projectId', 255)->nullable();
            if (!Schema::hasColumn('general_settings', 'pwa_fcm_messagingSenderId')) $table->string('pwa_fcm_messagingSenderId', 255)->nullable();
            if (!Schema::hasColumn('general_settings', 'pwa_fcm_appId')) $table->string('pwa_fcm_appId', 255)->nullable();
            if (!Schema::hasColumn('general_settings', 'pwa_fcm_serverKey')) $table->string('pwa_fcm_serverKey', 500)->nullable();
            if (!Schema::hasColumn('general_settings', 'pwa_icon')) $table->string('pwa_icon', 255)->nullable();
        });

        // E6 — webhook bookkeeping columns the controllers/job write.
        Schema::table('webhooks', function (Blueprint $table) {
            if (!Schema::hasColumn('webhooks', 'last_test_at')) $table->timestamp('last_test_at')->nullable();
            if (!Schema::hasColumn('webhooks', 'last_success_at')) $table->timestamp('last_success_at')->nullable();
        });
        Schema::table('webhook_deliveries', function (Blueprint $table) {
            if (!Schema::hasColumn('webhook_deliveries', 'response_time_ms')) $table->decimal('response_time_ms', 10, 2)->nullable();
            if (!Schema::hasColumn('webhook_deliveries', 'event_log_id')) $table->unsignedBigInteger('event_log_id')->nullable();
        });
        Schema::table('webhook_event_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('webhook_event_logs', 'status')) $table->string('status')->nullable();
        });

        // E1 — demand_pricing_rules: the read side + stats filter on these
        // (the write side maps trigger→occupancy band, kept as-is).
        Schema::table('demand_pricing_rules', function (Blueprint $table) {
            if (!Schema::hasColumn('demand_pricing_rules', 'demand_type')) $table->string('demand_type')->nullable();
            if (!Schema::hasColumn('demand_pricing_rules', 'start_date')) $table->date('start_date')->nullable();
            if (!Schema::hasColumn('demand_pricing_rules', 'end_date')) $table->date('end_date')->nullable();
        });

        // (c) C16 — role_permission pivot (Role::permissions() + Roles
        // controllers sync/detach/withCount on it; the roles.permissions
        // column from the base migration was superseded by this relation).
        if (!Schema::hasTable('role_permission')) {
            Schema::create('role_permission', function (Blueprint $table) {
                $table->unsignedBigInteger('role_id');
                $table->unsignedBigInteger('permission_id');
                $table->unique(['role_id', 'permission_id']);
                $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
                $table->foreign('permission_id')->references('id')->on('permissions')->cascadeOnDelete();
            });
        }

        // (c) C15 — resort_package_activities pivot.
        if (!Schema::hasTable('resort_package_activities')) {
            Schema::create('resort_package_activities', function (Blueprint $table) {
                $table->unsignedBigInteger('resort_package_id');
                $table->unsignedBigInteger('resort_activity_id');
                $table->unique(['resort_package_id', 'resort_activity_id'], 'rpa_pkg_act_unique');
                $table->foreign('resort_package_id')->references('id')->on('resort_packages')->cascadeOnDelete();
                $table->foreign('resort_activity_id')->references('id')->on('resort_activities')->cascadeOnDelete();
            });
        }

        // (c) A3 — system_alerts was deliberately dropped by
        // 2026_05_23_000001_drop_orphan_tables, but DatabaseMonitoringService
        // still stores every DB alert in it (silently lost ever since).
        // Recreate it in the original shape (2026_04_22_000001).
        if (!Schema::hasTable('system_alerts')) {
            Schema::create('system_alerts', function (Blueprint $table) {
                $table->id();
                $table->string('type')->default('system')->index();
                $table->enum('severity', ['CRITICAL', 'WARNING', 'INFO'])->default('INFO')->index();
                $table->string('title');
                $table->text('message');
                $table->string('category')->default('general')->index();
                $table->json('metadata')->nullable();
                $table->boolean('resolved')->default(false)->index();
                $table->timestamp('resolved_at')->nullable();
                $table->unsignedBigInteger('resolved_by')->nullable()->index();
                $table->boolean('acknowledged')->default(false)->index();
                $table->timestamp('acknowledged_at')->nullable();
                $table->unsignedBigInteger('acknowledged_by')->nullable()->index();
                $table->softDeletes();
                $table->timestamps();
                $table->index(['resolved', 'severity']);
                $table->index(['type', 'category']);
                $table->index(['created_at', 'severity']);
                $table->index(['acknowledged', 'resolved']);
            });
            Schema::table('system_alerts', function (Blueprint $table) {
                $table->foreign('resolved_by')->references('id')->on('admins')->onDelete('set null');
                $table->foreign('acknowledged_by')->references('id')->on('admins')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('system_alerts');
        Schema::dropIfExists('resort_package_activities');
        Schema::dropIfExists('role_permission');

        $drops = [
            'demand_pricing_rules' => ['demand_type', 'start_date', 'end_date'],
            'webhook_event_logs' => ['status'],
            'webhook_deliveries' => ['response_time_ms', 'event_log_id'],
            'webhooks' => ['last_test_at', 'last_success_at'],
            'general_settings' => ['pwa_app_name', 'pwa_short_name', 'pwa_description', 'pwa_theme_color', 'pwa_bg_color', 'pwa_install_prompt', 'pwa_fcm_apiKey', 'pwa_fcm_projectId', 'pwa_fcm_messagingSenderId', 'pwa_fcm_appId', 'pwa_fcm_serverKey', 'pwa_icon'],
            'hotels' => ['verification_status', 'verification_remark', 'verified_at'],
            'newsletter_subscribers' => ['business_model', 'subscription_source', 'status'],
            'digital_keys' => ['booked_room_id'],
            'upselling_opportunities' => ['recommendation_id', 'user_id', 'base_product_id', 'upsell_product_id', 'base_amount', 'upsell_amount', 'potential_revenue', 'status', 'reasoning'],
            'recommendation_training_data' => ['user_id', 'entity_id', 'entity_type', 'label', 'weight', 'source', 'used_in_training'],
            'recommendation_feedback' => ['user_id', 'feedback_type', 'rating', 'comments', 'is_helpful'],
            'recommendations' => ['is_active', 'user_id', 'target_entity_id', 'target_entity_type', 'score', 'confidence', 'reasoning', 'presented_at', 'clicked_at', 'converted_at', 'status'],
            'business_documents' => ['owner_id'],
            'housekeeping_tasks' => ['instructions', 'scheduled_for', 'created_by', 'completed_at'],
            'facilities' => ['icon'],
            'amenities' => ['name', 'icon'],
            'room_types' => ['image', 'minimum_monthly_days', 'monthly_discount_percentage'],
            'bookings' => ['total_room', 'late_checkout_charge'],
            'owners' => ['email_verified_at', 'country_name', 'city', 'state', 'zip', 'ev', 'sv', 'kyc_data', 'kyc_rejection_reason', 'verification_status', 'verification_remark', 'verified_at'],
            'users' => ['email_verified_at', 'kyc_status', 'ts', 'tv', 'kyc_data', 'kyc_rejection_reason', 'kyc_verified_at', 'kyc_remark', 'kyc_submitted_at'],
        ];

        foreach ($drops as $tableName => $columns) {
            if (!Schema::hasTable($tableName)) continue;
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $columns) {
                $existing = array_filter($columns, fn ($c) => Schema::hasColumn($tableName, $c));
                if (!empty($existing)) $table->dropColumn($existing);
            });
        }
    }
};
