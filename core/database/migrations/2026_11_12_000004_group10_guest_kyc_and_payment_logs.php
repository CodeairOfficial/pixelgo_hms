<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Group 10 (2026-11-12):
     * 1. payment_logs: event_booking_id so the banquet verify path
     *    (FA-044) can write a real payment log for event bookings
     *    (payment_logs.booking_id is the hotel-booking FK).
     * 2. owner_payment_gateways: re-encrypt stored gateway credentials
     *    (G2/FA-289). The model cast changes to 'encrypted:array' in
     *    the same patch; this migration uses the query builder (no
     *    model casts) and Crypt directly, so it works on plaintext
     *    rows regardless of the cast. Rows that already decrypt are
     *    skipped.
     *
     * NOTE: no guests columns are added here. The guests table
     * already carries the verification decision:
     * kyc_status ENUM('pending','verified','rejected','expired')
     * DEFAULT 'pending' + kyc_verified_at + kyc_verified_by +
     * kyc_rejection_reason (base schema, 0001_01_01_000005 +
     * later KYC alters). The Guest model's getKycStatusAttribute
     * accessor shadows that column on read with the
     * document-completeness strings 'Complete'/'Incomplete' (the
     * owner KYC panel and KycCollection stats depend on those
     * strings), so K5 reads/writes the decision through the
     * dedicated kyc_verification_status accessor instead.
     *
     * 3. room_types: slug. The column is in RoomType::$fillable and
     * the vendor-site room links + roomDetail() query it, but it was
     * never migrated — /rooms/{slug} 500d on the unknown column and
     * every room link rendered with a null slug. Added here with a
     * backfill (unique per hotel) and an auto-set hook on the model.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('room_types', 'slug')) {
            Schema::table('room_types', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('name');
                $table->index(['hotel_id', 'slug']);
            });
            foreach (DB::table('room_types')->select('id', 'hotel_id', 'name')->where(function ($q) {
                $q->whereNull('slug')->orWhere('slug', '');
            })->get() as $row) {
                $base = \Illuminate\Support\Str::slug($row->name ?: 'room') ?: 'room';
                $slug = $base;
                $n = 2;
                while (DB::table('room_types')->where('hotel_id', $row->hotel_id)->where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $n++;
                }
                DB::table('room_types')->where('id', $row->id)->update(['slug' => $slug]);
            }
        }

        if (! Schema::hasColumn('payment_logs', 'event_booking_id')) {
            Schema::table('payment_logs', function (Blueprint $table) {
                $table->unsignedBigInteger('event_booking_id')->nullable()->after('booking_id');
                $table->index('event_booking_id');
            });
        }

        // G2: re-encrypt plaintext gateway credentials in place.
        if (Schema::hasTable('owner_payment_gateways') && Schema::hasColumn('owner_payment_gateways', 'credentials')) {
            foreach (DB::table('owner_payment_gateways')->select('id', 'credentials')->get() as $row) {
                $value = $row->credentials;
                if ($value === null || $value === '') {
                    continue;
                }
                try {
                    Crypt::decryptString($value);
                    continue; // Already encrypted.
                } catch (\Throwable $e) {
                    // Plaintext (JSON) — encrypt it.
                }
                DB::table('owner_payment_gateways')
                    ->where('id', $row->id)
                    ->update(['credentials' => Crypt::encryptString($value)]);
            }
        }
    }

    public function down(): void
    {
        // G2 re-encryption is one-way by design (decrypting back to
        // plaintext on rollback would re-expose secrets); the
        // payment_logs column is dropped, the credentials stay
        // encrypted.
        if (Schema::hasColumn('room_types', 'slug')) {
            Schema::table('room_types', function (Blueprint $table) {
                $table->dropIndex(['hotel_id', 'slug']);
                $table->dropColumn('slug');
            });
        }

        if (Schema::hasColumn('payment_logs', 'event_booking_id')) {
            Schema::table('payment_logs', function (Blueprint $table) {
                $table->dropIndex(['event_booking_id']);
                $table->dropColumn('event_booking_id');
            });
        }
    }
};
