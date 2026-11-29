<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class NightAuditLock extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'hotel_id', 'audit_date', 'night_audit_id',
        'locked_by', 'locked_at', 'unlocked_by', 'unlocked_at',
    ];

    protected $casts = [
        'audit_date' => 'date',
        'locked_at' => 'datetime',
        'unlocked_at' => 'datetime',
    ];

    /** True when any date in [from, to) is locked for this owner/hotel. */
    public static function isLocked(int $ownerId, $hotelId, string $from, string $to): bool
    {
        return static::where('owner_id', $ownerId)
            ->whereNull('unlocked_at')
            ->when($hotelId, fn ($q) => $q->where(function ($q2) use ($hotelId) {
                $q2->where('hotel_id', $hotelId)->orWhereNull('hotel_id');
            }))
            ->whereDate('audit_date', '>=', $from)
            ->whereDate('audit_date', '<', $to)
            ->exists();
    }

    /** The locked dates inside [from, to), for the error message. */
    public static function lockedDates(int $ownerId, $hotelId, string $from, string $to): array
    {
        return static::where('owner_id', $ownerId)
            ->whereNull('unlocked_at')
            ->when($hotelId, fn ($q) => $q->where(function ($q2) use ($hotelId) {
                $q2->where('hotel_id', $hotelId)->orWhereNull('hotel_id');
            }))
            ->whereDate('audit_date', '>=', $from)
            ->whereDate('audit_date', '<', $to)
            ->orderBy('audit_date')
            ->pluck('audit_date')
            ->map(fn ($d) => \Carbon\Carbon::parse($d)->toDateString())
            ->all();
    }
}
