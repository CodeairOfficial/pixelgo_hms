<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class ParkingZone extends Model
{
    use CurrentOwner;
    protected $table = 'parking_zones';
    protected $guarded = ['id'];

    public function slots()
    {
        return $this->hasMany(ParkingSlot::class, 'parking_zone_id');
    }
}
