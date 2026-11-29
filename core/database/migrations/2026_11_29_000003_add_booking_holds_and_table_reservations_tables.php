<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('resort_bookings') && !Schema::hasColumn('resort_bookings', 'expires_at')) {
            Schema::table('resort_bookings', function (Blueprint $table) {
                $table->timestamp('expires_at')->nullable()->after('status')->index('resort_bookings_expires_idx');
            });
        }

        if (Schema::hasTable('bookings') && !Schema::hasColumn('bookings', 'expires_at')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->timestamp('expires_at')->nullable()->after('status')->index('bookings_expires_idx');
            });
        }

        if (!Schema::hasTable('restaurant_table_reservations')) {
            Schema::create('restaurant_table_reservations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->index();
                $table->unsignedBigInteger('outlet_id')->nullable()->index();
                $table->unsignedBigInteger('table_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('guest_name', 191);
                $table->string('guest_phone', 40)->nullable();
                $table->unsignedInteger('party_size')->default(2);
                $table->date('reservation_date')->index();
                $table->time('start_time');
                $table->time('end_time');
                $table->string('status', 32)->default('pending')->index();
                $table->timestamp('expires_at')->nullable()->index();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['outlet_id', 'table_id', 'reservation_date'], 'resto_res_slot_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_table_reservations');

        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'expires_at')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('expires_at');
            });
        }

        if (Schema::hasTable('resort_bookings') && Schema::hasColumn('resort_bookings', 'expires_at')) {
            Schema::table('resort_bookings', function (Blueprint $table) {
                $table->dropColumn('expires_at');
            });
        }
    }
};
