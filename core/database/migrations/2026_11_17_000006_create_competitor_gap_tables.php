<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Competitor stream C1-C14 (2026-11-17). Additive only: every table is
 * created only if missing, so re-running is safe.
 *
 * C1  offline_sync_logs     - server-side idempotency + conflict record
 * C4  group_bookings, group_booking_rooms, booking_corrections
 * C2  folio_entries         - night-audit folio posting
 * C9  (columns on guest_frro_compliances, see 000007)
 * C12 linen_items, linen_movements
 * C5  ical_feeds
 * C6  support_settings
 * C11 (export is on-demand; import uses booking_history_imports)
 * C13 chart_of_accounts, ledger_entries
 * C14 feature_requests
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('offline_sync_logs')) {
            Schema::create('offline_sync_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->index();
                $table->string('idempotency_key', 128)->unique();
                $table->string('action_type', 60)->index();
                $table->string('endpoint', 255)->nullable();
                $table->longText('payload')->nullable();
                $table->string('result', 30)->default('applied'); // applied, duplicate, conflict
                $table->longText('server_state')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('group_bookings')) {
            Schema::create('group_bookings', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->index();
                $table->unsignedBigInteger('hotel_id')->nullable()->index();
                $table->string('group_code', 40)->unique();
                $table->string('group_name');
                $table->string('contact_name')->nullable();
                $table->string('contact_phone', 30)->nullable();
                $table->string('contact_email')->nullable();
                $table->date('check_in');
                $table->date('check_out');
                $table->decimal('group_discount_percent', 5, 2)->default(0);
                $table->string('status', 30)->default('active'); // active, completed, cancelled
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('group_booking_rooms')) {
            Schema::create('group_booking_rooms', function (Blueprint $table) {
                $table->id();
                $table->foreignId('group_booking_id')->constrained('group_bookings')->cascadeOnDelete();
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
                $table->unsignedBigInteger('room_type_id')->nullable()->index();
                $table->unsignedBigInteger('room_id')->nullable()->index();
                $table->date('check_in');
                $table->date('check_out');
                $table->string('guest_name')->nullable();
                $table->string('status', 30)->default('active');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('booking_corrections')) {
            Schema::create('booking_corrections', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->index();
                $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
                $table->string('correction_type', 40); // date_change, post_checkout, back_date
                $table->longText('old_value')->nullable();
                $table->longText('new_value')->nullable();
                $table->text('reason');
                $table->unsignedBigInteger('corrected_by')->nullable();
                $table->string('corrected_by_role', 40)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('folio_entries')) {
            Schema::create('folio_entries', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->index();
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
                $table->date('audit_date')->index();
                $table->string('entry_type', 40); // room_charge, fnb_charge, tax, ota_clearing, other
                $table->string('description')->nullable();
                $table->decimal('amount', 12, 2)->default(0);
                $table->decimal('tax_amount', 12, 2)->default(0);
                $table->unsignedBigInteger('night_audit_id')->nullable()->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('linen_items')) {
            Schema::create('linen_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->index();
                $table->unsignedBigInteger('hotel_id')->nullable()->index();
                $table->string('name'); // e.g. Bath Towel, Bed Sheet (Double)
                $table->string('category', 60)->default('general'); // bed, bath, table, other
                $table->integer('total_quantity')->default(0);
                $table->integer('in_use_quantity')->default(0);
                $table->integer('in_laundry_quantity')->default(0);
                $table->integer('damaged_quantity')->default(0);
                $table->integer('minimum_quantity')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('linen_movements')) {
            Schema::create('linen_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('linen_item_id')->constrained('linen_items')->cascadeOnDelete();
                $table->unsignedInteger('owner_id')->index();
                $table->string('movement_type', 30); // issue, return, laundry_out, laundry_in, damage, discard, purchase
                $table->integer('quantity');
                $table->unsignedBigInteger('room_id')->nullable()->index();
                $table->unsignedBigInteger('booking_id')->nullable()->index();
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('recorded_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('ical_feeds')) {
            Schema::create('ical_feeds', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->index();
                $table->unsignedBigInteger('hotel_id')->nullable()->index();
                $table->unsignedBigInteger('room_type_id')->nullable()->index();
                $table->string('source', 40); // booking_com, airbnb, agoda, expedia, other
                $table->string('feed_url', 1000);
                $table->string('direction', 20)->default('import'); // import, export
                $table->timestamp('last_synced_at')->nullable();
                $table->timestamp('last_success_at')->nullable();
                $table->text('last_error')->nullable();
                $table->integer('blocked_dates_imported')->default(0);
                $table->longText('blocked_dates')->nullable(); // JSON list of YYYY-MM-DD dates imported from the feed
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('support_settings')) {
            Schema::create('support_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->unique();
                $table->string('support_owner_name')->nullable();
                $table->string('support_owner_email')->nullable();
                $table->string('whatsapp_number', 30)->nullable();
                $table->integer('response_hours_standard')->default(4);
                $table->integer('response_hours_urgent')->default(1);
                $table->string('night_cover_start', 5)->default('18:00');
                $table->string('night_cover_end', 5)->default('08:00');
                $table->string('night_cover_note')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('booking_history_imports')) {
            Schema::create('booking_history_imports', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->index();
                $table->string('source', 60)->default('csv');
                $table->string('filename')->nullable();
                $table->integer('rows_total')->default(0);
                $table->integer('rows_imported')->default(0);
                $table->integer('rows_skipped')->default(0);
                $table->longText('errors')->nullable();
                $table->string('status', 30)->default('completed');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('chart_of_accounts')) {
            Schema::create('chart_of_accounts', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->index();
                $table->string('code', 20);
                $table->string('name');
                $table->string('account_type', 30); // asset, liability, income, expense, equity
                $table->string('cash_box_type', 30)->nullable(); // cash, bank, upi, card, wallet
                $table->boolean('is_system')->default(false);
                $table->timestamps();
                $table->unique(['owner_id', 'code']);
            });
        }

        if (!Schema::hasTable('ledger_entries')) {
            Schema::create('ledger_entries', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->index();
                $table->foreignId('account_id')->nullable()->constrained('chart_of_accounts')->nullOnDelete();
                $table->date('entry_date')->index();
                $table->string('entry_type', 30); // expense, income, transfer, adjustment
                $table->string('category', 80)->nullable();
                $table->string('cash_box_type', 30)->nullable();
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('description')->nullable();
                $table->string('reference')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('feature_requests')) {
            Schema::create('feature_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('owner_id')->nullable()->index();
                $table->string('hotel_name')->nullable();
                $table->string('contact_name')->nullable();
                $table->string('contact_email')->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('category', 60)->default('general');
                $table->string('status', 30)->default('new'); // new, under_review, planned, in_progress, shipped, declined
                $table->integer('votes')->default(0);
                $table->text('staff_note')->nullable();
                $table->timestamp('shipped_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach (['feature_requests', 'ledger_entries', 'chart_of_accounts', 'booking_history_imports', 'support_settings', 'ical_feeds', 'linen_movements', 'linen_items', 'folio_entries', 'booking_corrections', 'group_booking_rooms', 'group_bookings', 'offline_sync_logs'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
