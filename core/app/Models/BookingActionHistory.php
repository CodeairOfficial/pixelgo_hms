<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class BookingActionHistory extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'booking_id',
        'room_id', 
        'action_type',
        'remark',
        'action_by'
    ];

    // Action Type Constants
    const ACTION_LATE_CHECKOUT = 'late_checkout';
    const ACTION_WAIVER_APPLIED = 'waiver_applied';
    const ACTION_GRACE_PERIOD_APPLIED = 'grace_period_applied';

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function actionBy()
    {
        return $this->belongsTo(Owner::class, 'action_by');
    }
}
