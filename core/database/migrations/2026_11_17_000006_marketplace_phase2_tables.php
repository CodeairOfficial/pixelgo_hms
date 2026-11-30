<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Marketplace phase 2 (A1/A2/A3/A4/A6) — additive only.
 * Every create uses "if not exists" and every column add checks
 * hasColumn, so the migration is safe to run on a live database that
 * already has some of these objects.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── A3: outlet time slots (restaurant / bar table slots) ──────
        if (!Schema::hasTable('outlet_slots')) {
            Schema::create('outlet_slots', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('outlet_id')->index();
                $table->string('reservation_type', 30)->default('restaurant'); // restaurant, bar
                $table->string('label', 50); // e.g. "19:30"
                $table->time('slot_start');
                $table->time('slot_end');
                $table->unsignedInteger('seats')->default(0); // 0 = unlimited
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->index(['outlet_id', 'reservation_type', 'is_active']);
            });
        }

        // ── A4: guest price alerts ────────────────────────────────────
        if (!Schema::hasTable('price_alerts')) {
            Schema::create('price_alerts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('outlet_id')->index();
                $table->unsignedBigInteger('room_type_id')->nullable()->index();
                $table->string('city', 100)->nullable();
                $table->date('check_in')->nullable();
                $table->date('check_out')->nullable();
                $table->decimal('target_price', 12, 2);
                $table->decimal('last_checked_price', 12, 2)->nullable();
                $table->string('status', 20)->default('active'); // active, triggered, expired
                $table->timestamp('notified_at')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'status']);
            });
        }

        // ── A1: idempotency keys for booking / hold endpoints ─────────
        if (!Schema::hasTable('idempotency_keys')) {
            Schema::create('idempotency_keys', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100);
                $table->string('endpoint', 120);
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('request_hash', 64);
                $table->unsignedSmallInteger('response_status');
                $table->longText('response_body');
                $table->timestamp('expires_at')->index();
                $table->timestamps();
                $table->unique(['key', 'endpoint']);
            });
        }

        // ── A6: marketplace funnel / search analytics events ──────────
        if (!Schema::hasTable('marketplace_analytics_events')) {
            Schema::create('marketplace_analytics_events', function (Blueprint $table) {
                $table->id();
                $table->string('event', 60)->index(); // search, hold_created, booking_created, ...
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->json('properties')->nullable();
                $table->timestamps();
                $table->index(['event', 'created_at']);
            });
        }

        // ── A1: coupon / loyalty columns on bookings ──────────────────
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'coupon_code')) {
                $col = $table->string('coupon_code', 50)->nullable();
                if (Schema::hasColumn('bookings', 'total_discount')) {
                    $col->after('total_discount');
                }
            }
            if (!Schema::hasColumn('bookings', 'coupon_discount')) {
                $table->decimal('coupon_discount', 12, 2)->default(0)->after('coupon_code');
            }
            if (!Schema::hasColumn('bookings', 'loyalty_points_burned')) {
                $table->unsignedInteger('loyalty_points_burned')->default(0)->after('coupon_discount');
            }
            if (!Schema::hasColumn('bookings', 'loyalty_discount')) {
                $table->decimal('loyalty_discount', 12, 2)->default(0)->after('loyalty_points_burned');
            }
            if (!Schema::hasColumn('bookings', 'loyalty_awarded_at')) {
                $table->timestamp('loyalty_awarded_at')->nullable()->after('loyalty_discount');
            }
            if (!Schema::hasColumn('bookings', 'idempotency_key')) {
                $table->string('idempotency_key', 100)->nullable()->after('loyalty_awarded_at');
            }
        });

        // ── A2: resort package capacity + kids pricing ────────────────
        Schema::table('resort_packages', function (Blueprint $table) {
            if (!Schema::hasColumn('resort_packages', 'capacity')) {
                $table->unsignedInteger('capacity')->default(0)->after('price'); // 0 = use config default
            }
            if (!Schema::hasColumn('resort_packages', 'kids_price_factor')) {
                $table->decimal('kids_price_factor', 5, 2)->nullable()->after('capacity'); // null = config default
            }
        });

        // ── A2: banquet package -> venue link (table has no venue_id) ─
        Schema::table('event_packages', function (Blueprint $table) {
            if (!Schema::hasColumn('event_packages', 'venue_id')) {
                $table->unsignedBigInteger('venue_id')->nullable()->index()->after('owner_id');
            }
            if (!Schema::hasColumn('event_packages', 'pricing_type')) {
                // flat = one price per booking, per_guest = price x guest_count
                $table->string('pricing_type', 20)->default('flat')->after('price');
            }
        });

        // ── A2: multi-day banquet bookings ────────────────────────────
        Schema::table('event_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('event_bookings', 'end_date')) {
                $table->date('end_date')->nullable()->after('event_date');
            }
        });

        // ── A3: table reservation -> slot + age-gate proof ────────────
        Schema::table('dining_table_reservations', function (Blueprint $table) {
            if (!Schema::hasColumn('dining_table_reservations', 'outlet_slot_id')) {
                $table->unsignedBigInteger('outlet_slot_id')->nullable()->index()->after('table_id');
            }
            if (!Schema::hasColumn('dining_table_reservations', 'age_confirmed')) {
                $table->boolean('age_confirmed')->default(false)->after('special_requests');
            }
            if (!Schema::hasColumn('dining_table_reservations', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('age_confirmed');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketplace_analytics_events');
        Schema::dropIfExists('idempotency_keys');
        Schema::dropIfExists('price_alerts');
        Schema::dropIfExists('outlet_slots');

        foreach ([
            'bookings' => ['coupon_code', 'coupon_discount', 'loyalty_points_burned', 'loyalty_discount', 'loyalty_awarded_at', 'idempotency_key'],
            'resort_packages' => ['capacity', 'kids_price_factor'],
            'event_packages' => ['venue_id', 'pricing_type'],
            'event_bookings' => ['end_date'],
            'dining_table_reservations' => ['outlet_slot_id', 'age_confirmed', 'date_of_birth'],
        ] as $table => $columns) {
            Schema::table($table, function (Blueprint $table) use ($columns) {
                $drop = array_filter($columns, fn ($c) => Schema::hasColumn($table->getTable(), $c));
                if ($drop) {
                    $table->dropColumn($drop);
                }
            });
        }
    }
};
