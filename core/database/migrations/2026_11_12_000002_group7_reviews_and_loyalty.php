<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Group 7 (2026-11-12): reviews + loyalty fulfilment columns.
//
// The `reviews` table already exists in the DB (vendor dump, 0 rows, no
// migration on record) with only id/owner_id/rating/comment. This migration
// completes it in place instead of dropping it, so any pre-existing rows
// survive on production. Loyalty redemptions gain the fulfilment columns
// the fulfil/cancel paths already write behind hasColumn guards (FA-377,
// FA-421), plus a voucher code issued at redeem time (the fulfilment
// artefact for the guest).
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('hotel_id')->constrained('hotels')->onDelete('cascade');
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('set null');
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->unsignedTinyInteger('rating');
                $table->text('comment')->nullable();
                $table->text('response')->nullable();
                $table->timestamp('responded_at')->nullable();
                $table->string('status', 20)->default('pending'); // pending, approved, rejected
                $table->boolean('is_verified')->default(false);
                $table->timestamps();
                $table->unique(['user_id', 'hotel_id']);
            });
        } else {
            Schema::table('reviews', function (Blueprint $table) {
                // Nullable here: the pre-existing stub table may hold rows
                // with no user/hotel yet; new reviews always set both.
                if (!Schema::hasColumn('reviews', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
                }
                if (!Schema::hasColumn('reviews', 'hotel_id')) {
                    $table->foreignId('hotel_id')->nullable()->after('user_id')->constrained('hotels')->onDelete('cascade');
                }
                if (!Schema::hasColumn('reviews', 'booking_id')) {
                    $table->foreignId('booking_id')->nullable()->after('hotel_id')->constrained('bookings')->onDelete('set null');
                }
                if (!Schema::hasColumn('reviews', 'status')) {
                    $table->string('status', 20)->default('pending')->after('comment');
                }
                if (!Schema::hasColumn('reviews', 'response')) {
                    $table->text('response')->nullable()->after('comment');
                }
                if (!Schema::hasColumn('reviews', 'responded_at')) {
                    $table->timestamp('responded_at')->nullable()->after('response');
                }
                if (!Schema::hasColumn('reviews', 'is_verified')) {
                    $table->boolean('is_verified')->default(false)->after('status');
                }
            });

            // One review per user per hotel (FA-037).
            $hasUnique = collect(\Illuminate\Support\Facades\DB::select('SHOW INDEX FROM reviews'))
                ->contains(fn($i) => $i->Key_name === 'reviews_user_id_hotel_id_unique');
            if (!$hasUnique) {
                Schema::table('reviews', function (Blueprint $table) {
                    $table->unique(['user_id', 'hotel_id']);
                });
            }
        }

        if (Schema::hasTable('loyalty_redemptions')) {
            Schema::table('loyalty_redemptions', function (Blueprint $table) {
                if (!Schema::hasColumn('loyalty_redemptions', 'fulfilled_at')) {
                    $table->timestamp('fulfilled_at')->nullable()->after('status');
                }
                if (!Schema::hasColumn('loyalty_redemptions', 'fulfillment_note')) {
                    $table->text('fulfillment_note')->nullable()->after('fulfilled_at');
                }
                if (!Schema::hasColumn('loyalty_redemptions', 'cancellation_reason')) {
                    $table->string('cancellation_reason')->nullable()->after('fulfillment_note');
                }
                if (!Schema::hasColumn('loyalty_redemptions', 'code')) {
                    $table->string('code', 32)->nullable()->unique()->after('cancellation_reason');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('loyalty_redemptions')) {
            Schema::table('loyalty_redemptions', function (Blueprint $table) {
                foreach (['code', 'cancellation_reason', 'fulfillment_note', 'fulfilled_at'] as $col) {
                    if (Schema::hasColumn('loyalty_redemptions', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        // Only drop the reviews columns this migration added; the stub table
        // predates it and stays.
        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropUnique(['user_id', 'hotel_id']);
                foreach (['is_verified', 'responded_at', 'response', 'status', 'booking_id', 'hotel_id', 'user_id'] as $col) {
                    if (Schema::hasColumn('reviews', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
