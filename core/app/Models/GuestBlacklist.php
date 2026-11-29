<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class GuestBlacklist extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'guest_id', 'name', 'mobile', 'email', 'reason',
        'blocked_by', 'status',
    ];

    /** The active block for this owner matching a mobile or an email, if any. */
    public static function blockedFor(int $ownerId, ?string $mobile, ?string $email): ?self
    {
        return static::where('owner_id', $ownerId)
            ->where('status', 'active')
            ->where(function ($q) use ($mobile, $email) {
                if ($mobile) {
                    $q->orWhere('mobile', $mobile);
                }
                if ($email) {
                    $q->orWhere('email', $email);
                }
            })
            ->first();
    }
}
