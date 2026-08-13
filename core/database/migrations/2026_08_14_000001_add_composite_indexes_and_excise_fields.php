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
        // 1. Add Composite Indexes for Bookings Table
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (Schema::hasColumn('bookings', 'check_in')) {
                    $table->index(['owner_id', 'status', 'check_in'], 'idx_bookings_owner_status_checkin');
                } elseif (Schema::hasColumn('bookings', 'created_at')) {
                    $table->index(['owner_id', 'status', 'created_at'], 'idx_bookings_owner_status_created');
                }
            });
        }

        // 2. Add Composite Indexes for Restaurant Orders Table
        if (Schema::hasTable('restaurant_orders')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                if (Schema::hasColumn('restaurant_orders', 'owner_id') && Schema::hasColumn('restaurant_orders', 'status')) {
                    $table->index(['owner_id', 'status', 'created_at'], 'idx_rest_orders_owner_status_created');
                }
            });
        }

        // 3. Add Composite Indexes for Bar Orders Table
        if (Schema::hasTable('bar_orders')) {
            Schema::table('bar_orders', function (Blueprint $table) {
                if (Schema::hasColumn('bar_orders', 'owner_id') && Schema::hasColumn('bar_orders', 'status')) {
                    $table->index(['owner_id', 'status', 'created_at'], 'idx_bar_orders_owner_status_created');
                }
            });
        }

        // 4. Add Composite Indexes for Event Bookings Table
        if (Schema::hasTable('event_bookings')) {
            Schema::table('event_bookings', function (Blueprint $table) {
                if (Schema::hasColumn('event_bookings', 'owner_id') && Schema::hasColumn('event_bookings', 'status')) {
                    $table->index(['owner_id', 'status', 'event_date'], 'idx_event_bookings_owner_status_date');
                }
            });
        }

        // 5. Add Excise Permit Fields to Bar Items Table
        if (Schema::hasTable('bar_items')) {
            Schema::table('bar_items', function (Blueprint $table) {
                if (!Schema::hasColumn('bar_items', 'excise_permit_number')) {
                    $table->string('excise_permit_number', 100)->nullable();
                }
                if (!Schema::hasColumn('bar_items', 'liquor_batch_number')) {
                    $table->string('liquor_batch_number', 100)->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (Schema::hasColumn('bookings', 'check_in')) {
                    $table->dropIndex('idx_bookings_owner_status_checkin');
                } elseif (Schema::hasColumn('bookings', 'created_at')) {
                    $table->dropIndex('idx_bookings_owner_status_created');
                }
            });
        }

        if (Schema::hasTable('restaurant_orders')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                $table->dropIndex('idx_rest_orders_owner_status_created');
            });
        }

        if (Schema::hasTable('bar_orders')) {
            Schema::table('bar_orders', function (Blueprint $table) {
                $table->dropIndex('idx_bar_orders_owner_status_created');
            });
        }

        if (Schema::hasTable('event_bookings')) {
            Schema::table('event_bookings', function (Blueprint $table) {
                $table->dropIndex('idx_event_bookings_owner_status_date');
            });
        }

        if (Schema::hasTable('bar_items')) {
            Schema::table('bar_items', function (Blueprint $table) {
                $table->dropColumn(['excise_permit_number', 'liquor_batch_number']);
            });
        }
    }
};
