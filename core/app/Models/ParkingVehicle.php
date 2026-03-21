<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class ParkingVehicle extends Model
{
    use CurrentOwner;
    protected $table = 'parking_vehicles';
    protected $guarded = ['id'];
    protected $dates = ['entry_time', 'exit_time'];

    public function slot()
    {
        return $this->belongsTo(ParkingSlot::class, 'parking_slot_id');
    }
}
