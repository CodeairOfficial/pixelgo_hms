<?php

use App\Services\GuestIdentityMerger;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Unify the two guest identities into ONE (`guests`).
     *
     * The vendor-site register wrote `guest_accounts`, but the `guest`
     * guard, the vendor-site login and the dashboard all run on `Guest`
     * — so a self-registered account could never log in. This migration
     * merges every live GuestAccount row into `guests` (claim-or-create,
     * see GuestIdentityMerger), re-points bookings/wishlist/preferences
     * at the merged Guest id, and renames the identity columns so no
     * guest data still keys off `guest_accounts`.
     *
     * The `guest_accounts` table itself is KEPT as an archive (rows are
     * never deleted here); only new writes stop. down() restores the
     * schema only — merged Guest rows are kept by design, never deleted.
     *
     * Note on the try/catch: Laravel executes a Schema::table closure's
     * statements AFTER the closure returns, so a catch inside the
     * closure catches nothing — the whole Schema::table call is wrapped
     * instead. Drops run foreign-key first, then the unique index:
     * MySQL refuses to drop an index a foreign key still needs (1553).
     */
    public function up(): void
    {
        // guest_wishlist: guest_account_id -> guest_id (+ room_type_id,
        // which the dashboard wishlist page already expects but the
        // table never had). Table is empty on a fresh install; the
        // merger re-points any existing rows before the old column goes.
        try {
            Schema::table('guest_wishlist', function (Blueprint $table) {
                if (Schema::hasColumn('guest_wishlist', 'guest_account_id')) {
                    $table->dropForeign(['guest_account_id']);
                    $table->dropUnique(['guest_account_id', 'hotel_id']);
                }
                if (!Schema::hasColumn('guest_wishlist', 'guest_id')) {
                    $table->unsignedBigInteger('guest_id')->nullable()->after('id');
                }
                if (!Schema::hasColumn('guest_wishlist', 'room_type_id')) {
                    $table->unsignedBigInteger('room_type_id')->nullable()->after('guest_id');
                }
            });
        } catch (\Exception $e) {
            // Already migrated, or a state this run cannot change.
        }
        try {
            Schema::table('guest_wishlist', function (Blueprint $table) {
                $table->foreign('guest_id')->references('id')->on('guests')->onDelete('cascade');
                $table->foreign('room_type_id')->references('id')->on('room_types')->onDelete('cascade');
                $table->unique(['guest_id', 'hotel_id', 'room_type_id']);
            });
        } catch (\Exception $e) {
            // FK/unique already present.
        }

        // guest_preferences: guest_account_id -> guest_id.
        try {
            Schema::table('guest_preferences', function (Blueprint $table) {
                if (Schema::hasColumn('guest_preferences', 'guest_account_id')) {
                    $table->dropForeign(['guest_account_id']);
                    $table->dropUnique(['guest_account_id']);
                }
                if (!Schema::hasColumn('guest_preferences', 'guest_id')) {
                    $table->unsignedBigInteger('guest_id')->nullable()->after('id');
                }
            });
        } catch (\Exception $e) {
            // Already migrated, or a state this run cannot change.
        }
        try {
            Schema::table('guest_preferences', function (Blueprint $table) {
                $table->foreign('guest_id')->references('id')->on('guests')->onDelete('cascade');
                $table->unique(['guest_id']);
            });
        } catch (\Exception $e) {
            // FK/unique already present.
        }

        $counts = (new GuestIdentityMerger())->mergeAll();
        if (isset($this->command)) {
            $this->command->info('Guest identity merge: ' . json_encode($counts));
        }

        Schema::table('guest_wishlist', function (Blueprint $table) {
            if (Schema::hasColumn('guest_wishlist', 'guest_account_id')) {
                $table->dropColumn('guest_account_id');
            }
        });
        Schema::table('guest_preferences', function (Blueprint $table) {
            if (Schema::hasColumn('guest_preferences', 'guest_account_id')) {
                $table->dropColumn('guest_account_id');
            }
        });
    }

    /**
     * Schema-only reversal. Merged Guest rows are NOT deleted.
     */
    public function down(): void
    {
        try {
            Schema::table('guest_wishlist', function (Blueprint $table) {
                $table->dropForeign(['guest_id']);
                $table->dropForeign(['room_type_id']);
                $table->dropUnique(['guest_id', 'hotel_id', 'room_type_id']);
                if (Schema::hasColumn('guest_wishlist', 'guest_id')) {
                    $table->dropColumn('guest_id');
                }
                if (Schema::hasColumn('guest_wishlist', 'room_type_id')) {
                    $table->dropColumn('room_type_id');
                }
                if (!Schema::hasColumn('guest_wishlist', 'guest_account_id')) {
                    $table->unsignedBigInteger('guest_account_id')->after('id');
                }
            });
        } catch (\Exception $e) {
            // Already reverted, or a state this run cannot change.
        }
        try {
            Schema::table('guest_wishlist', function (Blueprint $table) {
                $table->foreign('guest_account_id')->references('id')->on('guest_accounts')->onDelete('cascade');
                $table->unique(['guest_account_id', 'hotel_id']);
            });
        } catch (\Exception $e) {
            // FK/unique already present.
        }

        try {
            Schema::table('guest_preferences', function (Blueprint $table) {
                $table->dropForeign(['guest_id']);
                $table->dropUnique(['guest_id']);
                if (Schema::hasColumn('guest_preferences', 'guest_id')) {
                    $table->dropColumn('guest_id');
                }
                if (!Schema::hasColumn('guest_preferences', 'guest_account_id')) {
                    $table->unsignedBigInteger('guest_account_id')->after('id');
                }
            });
        } catch (\Exception $e) {
            // Already reverted, or a state this run cannot change.
        }
        try {
            Schema::table('guest_preferences', function (Blueprint $table) {
                $table->foreign('guest_account_id')->references('id')->on('guest_accounts')->onDelete('cascade');
                $table->unique(['guest_account_id']);
            });
        } catch (\Exception $e) {
            // FK/unique already present.
        }
    }
};
