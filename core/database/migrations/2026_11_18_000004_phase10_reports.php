<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 10 G4 — reports, night-audit lock, pricing (competitor
     * rows 394, 784, 803, 805, 808, 752, 1142, 1126, 830, 1183).
     *
     * - night_audit_locks (row 394): a completed audit locks its date;
     *   staff cannot proceed without completing the audit, and locked
     *   dates refuse back-date corrections. Unlock keeps the row with
     *   unlocked_at so the override stays auditable.
     * - budgets (row 1142): monthly budgets by category, copyable from
     *   the prior year with an optional percentage adjustment.
     * - booking_short_links (row 830): a short public link per booking
     *   for the calendar / sharing.
     * - room_types.single/double_occupancy_price (row 1126): single
     *   vs double occupancy rates.
     */
    public function up(): void
    {
        Schema::create('night_audit_locks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id')->nullable();
            $table->date('audit_date');
            $table->unsignedBigInteger('night_audit_id')->nullable();
            $table->unsignedBigInteger('locked_by')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->unsignedBigInteger('unlocked_by')->nullable();
            $table->timestamp('unlocked_at')->nullable();
            $table->timestamps();

            $table->unique(['owner_id', 'hotel_id', 'audit_date']);
            $table->index(['owner_id', 'audit_date']);
        });

        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('hotel_id')->nullable();
            $table->unsignedInteger('year');
            $table->unsignedInteger('month');
            $table->string('category', 100);
            $table->decimal('amount', 12, 2);
            $table->timestamps();

            $table->unique(['owner_id', 'hotel_id', 'year', 'month', 'category']);
        });

        Schema::create('booking_short_links', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('booking_id');
            $table->string('code', 20)->unique();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->index(['owner_id', 'booking_id']);
        });

        Schema::table('room_types', function (Blueprint $table) {
            $table->decimal('single_occupancy_price', 12, 2)->default(0)->after('daily_price');
            $table->decimal('double_occupancy_price', 12, 2)->default(0)->after('single_occupancy_price');
        });
    }

    public function down(): void
    {
        Schema::table('room_types', function (Blueprint $table) {
            $table->dropColumn(['single_occupancy_price', 'double_occupancy_price']);
        });
        Schema::dropIfExists('booking_short_links');
        Schema::dropIfExists('budgets');
        Schema::dropIfExists('night_audit_locks');
    }
};
