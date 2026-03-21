<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class HrmPosition extends Model
{
    use CurrentOwner;
    protected $table = 'hrm_positions';
    protected $guarded = ['id'];
}
