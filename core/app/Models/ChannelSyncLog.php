<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Phase 8 (A5): one row per channel-manager sync attempt triggered by
 * a marketplace booking change (or a manual sync). Status is pushed,
 * skipped_ical (no provider configured — the $0 iCal export is the
 * source of truth), or failed. Read through the channel-manager
 * status endpoint; vendors never write here directly.
 */
class ChannelSyncLog extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
