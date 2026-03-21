<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class TransportFlight extends Model
{
    use CurrentOwner;
    protected $table = 'tf_flight_details';
    protected $guarded = ['id'];
    protected $casts = [
        'departure' => 'datetime',
        'arrival' => 'datetime',
    ];
}
