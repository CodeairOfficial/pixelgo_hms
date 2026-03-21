<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class HrmLeaveType extends Model
{
    use CurrentOwner;
    protected $table = 'hrm_leave_types';
    protected $guarded = ['id'];
}
