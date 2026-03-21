<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class ParkingSlot extends Model
{
    use CurrentOwner;
    protected $table = 'parking_slots';
    protected $guarded = ['id'];

    public function zone()
    {
        return $this->belongsTo(ParkingZone::class, 'parking_zone_id');
    }

    public function activeVehicle()
    {
        return $this->hasOne(ParkingVehicle::class, 'parking_slot_id')->where('status', 1);
    }
}
