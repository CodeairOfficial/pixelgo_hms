<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class HrmLeave extends Model
{
    use CurrentOwner;
    protected $table = 'hrm_leaves';
    protected $guarded = ['id'];

    public function staff()
    {
        return $this->belongsTo(Owner::class, 'staff_id');
    }

    public function leaveType()
    {
        return $this->belongsTo(HrmLeaveType::class, 'leave_type_id');
    }
}
