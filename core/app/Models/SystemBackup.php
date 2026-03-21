<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class SystemBackup extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id',
        'hotel_id',
        'path',
        'size'
    ];
}

