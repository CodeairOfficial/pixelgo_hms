<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class HrmPayroll extends Model
{
    use CurrentOwner;
    protected $table = 'hrm_payrolls';
    protected $guarded = ['id'];

    public function staff()
    {
        return $this->belongsTo(Owner::class, 'staff_id');
    }
}
