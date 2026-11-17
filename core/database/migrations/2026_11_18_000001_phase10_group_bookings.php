<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 10 G1 — group bookings completion (competitor rows 131, 229,
     * 238, 399, 470, 575, 611, 623, 675, 729, 754, 867-871, 942, 1114,
     * 1115, 1143, 1164, 1167, 1168, 1193).
     *
     * - group_quotations: a priced quote for a group (rows 1115, 1084
     *   e-sign on acceptance). One group can have several quotes; only
     *   the latest sent one is current.
     * - folio_entries.group_booking_id + payer_name: the group master
     *   folio / pay-master account (rows 238, 729) and split payments
     *   per payer (row 611). booking_id stays nullable: a group charge
     *   belongs to the group, not to one room's booking.
     * - group_bookings.allotment_release_date: rooms held for a group
     *   release after this date (row 575).
     */
    public function up(): void
    {
        Schema::create('group_quotations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_booking_id');
            $table->unsignedBigInteger('owner_id');
            $table->json('lines');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->date('valid_until')->nullable();
            $table->string('status', 30)->default('draft');
            $table->string('signer_name', 255)->nullable();
            $table->text('signature_data')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();

            $table->foreign('group_booking_id')->references('id')->on('group_bookings')->onDelete('cascade');
            $table->index(['owner_id', 'status']);
        });

        Schema::table('folio_entries', function (Blueprint $table) {
            $table->unsignedBigInteger('group_booking_id')->nullable()->after('booking_id');
            $table->string('payer_name', 255)->nullable()->after('description');
            $table->foreign('group_booking_id')->references('id')->on('group_bookings')->onDelete('cascade');
        });

        Schema::table('group_bookings', function (Blueprint $table) {
            $table->date('allotment_release_date')->nullable()->after('check_out');
        });
    }

    public function down(): void
    {
        Schema::table('group_bookings', function (Blueprint $table) {
            $table->dropColumn('allotment_release_date');
        });
        Schema::table('folio_entries', function (Blueprint $table) {
            $table->dropForeign(['group_booking_id']);
            $table->dropColumn(['group_booking_id', 'payer_name']);
        });
        Schema::dropIfExists('group_quotations');
    }
};
