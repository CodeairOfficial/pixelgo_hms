<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DayShift extends Model
{
    protected $fillable = [
        'owner_id','opened_by','closed_by','opening_balance','closing_balance','opening_note','closing_note','opened_at','closed_at'
    ];

    protected $casts = [
        'opening_balance' => 'float',
        'closing_balance' => 'float',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime'
    ];
}

