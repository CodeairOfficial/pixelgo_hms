<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Unifies the two guest identities into ONE: the `guests` table, which
 * is what the `guest` guard's provider (`App\Models\Guest`) resolves.
 *
 * The split: vendor-site self-registration wrote `guest_accounts`
 * (firstname/lastname, owner_id), but the guard, the vendor-site login
 * and the vendor-site dashboard all run on `Guest` — so a
 * self-registered account could never log in, and logging a
 * GuestAccount into the guard resolved the id against the wrong table
 * on the next request. After this merge, registration writes `Guest`,
 * and every legacy GuestAccount row has a matching Guest row.
 *
 * Rules (no row is lost, nothing is overwritten):
 * - Match on (email, hotel_id). A matching Guest is CLAIMED: only
 *   still-empty credential/contact fields are filled from the account
 *   (password, mobile, email_verified_at, name). An existing password
 *   is never overwritten.
 * - No match: a new Guest row is created from the account (name =
 *   firstname + lastname, password copied verbatim — it is already a
 *   bcrypt hash — mobile = phone, status = is_active).
 * - Soft-deleted accounts are skipped, never resurrected; the
 *   guest_accounts rows themselves are kept as an archive.
 * - Bookings pointing at guest_account_id are re-pointed at the merged
 *   Guest id — unless the booking already has a guest_id, in which case
 *   it is left alone and counted as a conflict.
 * - Wishlist/preference rows are re-pointed the same way (their
 *   guest_id column must already exist — the merge migration adds it
 *   before calling this).
 *
 * Idempotent: re-running finds the already-merged Guest row and claims
 * it again without creating a duplicate.
 */
class GuestIdentityMerger
{
    public function mergeAll(): array
    {
        $counts = [
            'created' => 0,
            'claimed' => 0,
            'skipped_trashed' => 0,
            'bookings_repointed' => 0,
            'bookings_conflicted' => 0,
            'wishlist_repointed' => 0,
            'preferences_repointed' => 0,
        ];

        $counts['skipped_trashed'] = DB::table('guest_accounts')
            ->whereNotNull('deleted_at')->count();

        $map = []; // guest_account_id => guest_id
        $accounts = DB::table('guest_accounts')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get();

        foreach ($accounts as $account) {
            $guest = DB::table('guests')
                ->where('email', $account->email)
                ->where('hotel_id', $account->hotel_id)
                ->orderBy('id')
                ->first();

            if ($guest) {
                $fill = [];
                if (empty($guest->password) && !empty($account->password)) {
                    $fill['password'] = $account->password;
                }
                if (empty($guest->mobile) && !empty($account->phone)) {
                    $fill['mobile'] = $account->phone;
                }
                if (empty($guest->email_verified_at) && !empty($account->email_verified_at)) {
                    $fill['email_verified_at'] = $account->email_verified_at;
                }
                if (empty($guest->name)) {
                    $fill['name'] = $this->displayName($account);
                }
                if ($fill) {
                    DB::table('guests')->where('id', $guest->id)->update($fill);
                }
                $map[$account->id] = $guest->id;
                $counts['claimed']++;
                continue;
            }

            $map[$account->id] = DB::table('guests')->insertGetId([
                'name' => $this->displayName($account),
                'email' => mb_substr($account->email, 0, 100),
                'password' => $account->password,
                'mobile' => $account->phone,
                'hotel_id' => $account->hotel_id,
                'outlet_id' => $account->outlet_id,
                'module_type' => $account->module_type,
                'status' => (bool) $account->is_active,
                'email_verified_at' => $account->email_verified_at,
                'created_at' => $account->created_at,
                'updated_at' => $account->updated_at,
            ]);
            $counts['created']++;
        }

        if (Schema::hasColumn('bookings', 'guest_account_id')) {
            $bookings = DB::table('bookings')
                ->whereNotNull('guest_account_id')
                ->get(['id', 'guest_id', 'guest_account_id']);

            foreach ($bookings as $booking) {
                if (!isset($map[$booking->guest_account_id]) || !empty($booking->guest_id)) {
                    $counts['bookings_conflicted']++;
                    continue;
                }
                DB::table('bookings')->where('id', $booking->id)->update([
                    'guest_id' => $map[$booking->guest_account_id],
                    'guest_account_id' => null,
                ]);
                $counts['bookings_repointed']++;
            }
        }

        foreach (['guest_wishlist' => 'wishlist_repointed', 'guest_preferences' => 'preferences_repointed'] as $table => $key) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'guest_id') || !Schema::hasColumn($table, 'guest_account_id')) {
                continue;
            }
            foreach ($map as $accountId => $guestId) {
                $counts[$key] += DB::table($table)
                    ->where('guest_account_id', $accountId)
                    ->whereNull('guest_id')
                    ->update(['guest_id' => $guestId]);
            }
        }

        return $counts;
    }

    private function displayName(object $account): string
    {
        return mb_substr(trim(($account->firstname ?? '') . ' ' . ($account->lastname ?? '')), 0, 100);
    }
}
