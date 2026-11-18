<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventVenue extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    /**
     * Active venues are the bookable ones: the venues table carries a
     * plain `status` flag (1 = active), used the same way by the owner
     * EventVenue/EventPackage/EventBooking controllers.
     */
    public function scopeActive($query)
    {
        $query->where('status', 1);
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(BusinessOutlet::class);
    }
}
