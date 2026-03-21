<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class MaintenanceTicket extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id',
        'hotel_id',
        'asset',
        'issue',
        'severity',
        'status',
        'opened_at',
        'closed_at',
        'notes'
    ];
}

