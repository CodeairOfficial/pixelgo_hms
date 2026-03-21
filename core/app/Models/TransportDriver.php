<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class TransportDriver extends Model
{
    use CurrentOwner;

    protected $guarded = ['id'];
}
