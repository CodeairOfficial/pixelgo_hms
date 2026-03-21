<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class CleaningWorkflow extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id',
        'hotel_id',
        'name',
        'steps',
        'status',
        'notes'
    ];

    protected $casts = [
        'steps' => 'array'
    ];
}

