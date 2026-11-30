<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 10 G3 — guest safety and documents (competitor rows 1144,
     * 1158).
     *
     * - guest_blacklists: flag guests who book with false phone numbers
     *   and block their card / future bookings (row 1144). Matching is
     *   by mobile or email, per owner; removing a block keeps the row
     *   with status removed so the decision stays auditable.
     * - guest_documents: extra guest documents beyond ID proof, such as
     *   a late-arrival welcome letter (row 1158). Either a file or a
     *   text body (the letter itself) is stored.
     */
    public function up(): void
    {
        Schema::create('guest_blacklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('guest_id')->nullable();
            $table->string('name', 255)->nullable();
            $table->string('mobile', 40)->nullable();
            $table->string('email', 255)->nullable();
            $table->text('reason');
            $table->unsignedBigInteger('blocked_by')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestamps();

            $table->index(['owner_id', 'mobile']);
            $table->index(['owner_id', 'email']);
        });

        $guestIdUnsigned = true;
        $guestIdCol = \Illuminate\Support\Facades\DB::select(
            "SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'guests' AND COLUMN_NAME = 'id' LIMIT 1"
        );
        if (!empty($guestIdCol) && stripos((string) ($guestIdCol[0]->COLUMN_TYPE ?? ''), 'unsigned') === false) {
            $guestIdUnsigned = false;
        }

        Schema::create('guest_documents', function (Blueprint $table) use ($guestIdUnsigned) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            // Match guests.id signedness dynamically (unsignedBigInteger on fresh schemas,
            // signed bigInteger on legacy schemas) so FK creation succeeds on both.
            if ($guestIdUnsigned) {
                $table->unsignedBigInteger('guest_id');
            } else {
                $table->bigInteger('guest_id');
            }
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->string('doc_type', 50);
            $table->string('title', 255);
            $table->string('file_path', 500)->nullable();
            $table->text('content')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('guest_id')->references('id')->on('guests')->onDelete('cascade');
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->index(['owner_id', 'guest_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_documents');
        Schema::dropIfExists('guest_blacklists');
    }
};
