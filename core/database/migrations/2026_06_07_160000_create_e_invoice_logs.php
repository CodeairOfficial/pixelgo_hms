<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sprint 7.2 — E-invoice log.
 *
 * Every IRN-generation attempt (and every cancel) is recorded here so:
 *   - we can replay / retry failures without losing the original payload;
 *   - audit shows who triggered the call and when the IRP responded;
 *   - the IRN/QR is the source-of-truth even if the booking row is later edited.
 *
 * The link to the source document is polymorphic so the same table serves
 * bookings, restaurant orders, banquet bookings, and resort bookings.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('e_invoice_logs')) {
            return;
        }

        Schema::create('e_invoice_logs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('owner_id')->index();

            // Polymorphic: which document this IRN belongs to.
            $t->string('documentable_type', 64);
            $t->unsignedBigInteger('documentable_id');
            $t->index(['documentable_type', 'documentable_id'], 'einv_log_doc_idx');

            $t->string('document_number', 64);   // matches booking_number / invoice_number / etc.
            $t->date('document_date');
            $t->string('document_type', 8)->default('INV'); // INV | CRN | DBN

            $t->string('provider', 32)->default('null'); // cleartax | nic | null
            $t->string('status', 16)->default('pending'); // pending | success | failed | cancelled

            // What we sent to the IRP, exactly. Useful for diffing failed retries.
            $t->json('request_payload')->nullable();
            $t->json('response_payload')->nullable();

            // IRP response artefacts when status=success.
            $t->string('irn', 100)->nullable()->index();
            $t->string('ack_no', 64)->nullable();
            $t->timestamp('ack_at')->nullable();
            $t->text('qr_code')->nullable();

            // Cancellation metadata when status=cancelled.
            $t->timestamp('cancelled_at')->nullable();
            $t->string('cancel_reason_code', 8)->nullable();
            $t->string('cancel_remarks', 191)->nullable();

            $t->text('error_message')->nullable();
            $t->unsignedInteger('attempt_count')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('e_invoice_logs');
    }
};
