<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class HrmHoliday extends Model
{
    use CurrentOwner;
    protected $table = 'hrm_holidays';
    protected $guarded = ['id'];
}
