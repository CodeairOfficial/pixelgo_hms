<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class DutyRoster extends Model
{
    use CurrentOwner;

    protected $guarded = ['id'];
    protected $dates = ['start_time', 'end_time'];
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function staff()
    {
        return $this->belongsTo(Owner::class);
    }
}
