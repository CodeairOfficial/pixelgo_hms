<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 10 G2 — billing completions (competitor rows 836, 1134, 785,
     * 794, 1132).
     *
     * - booking_bill_splits (row 1134): split one bill across payers.
     * - booking_instalments (row 785): a deposit paid in monthly parts;
     *   amounts are stored, never computed on the fly from a deposit.
     * - service_prepayments (row 1132): prepayments for services such as
     *   spa treatments, which the Deposit model does not cover.
     * Long-stay monthly billing (row 794) posts FolioEntry rows, so it
     * needs no new table.
     */
    public function up(): void
    {
        Schema::create('booking_bill_splits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('owner_id');
            $table->string('payer_name', 255);
            $table->decimal('amount', 12, 2);
            $table->string('method', 50)->nullable();
            $table->string('reference', 100)->nullable();
            $table->string('status', 30)->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->index(['owner_id', 'booking_id']);
        });

        Schema::create('booking_instalments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('owner_id');
            $table->unsignedInteger('instalment_no');
            $table->decimal('amount', 12, 2);
            $table->date('due_date');
            $table->string('status', 30)->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_reference', 100)->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->unique(['booking_id', 'instalment_no']);
        });

        Schema::create('service_prepayments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('owner_id');
            $table->string('service_name', 255);
            $table->decimal('amount', 12, 2);
            $table->string('status', 30)->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->index(['owner_id', 'booking_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_prepayments');
        Schema::dropIfExists('booking_instalments');
        Schema::dropIfExists('booking_bill_splits');
    }
};
