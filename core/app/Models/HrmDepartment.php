<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class HrmDepartment extends Model
{
    use CurrentOwner;
    protected $table = 'hrm_departments';
    protected $guarded = ['id'];
}
