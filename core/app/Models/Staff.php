<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

/**
 * HRM staff roster (the `staff` table: owner_id, name, position, ...).
 * The class was missing even though App\Models\Staff is imported by
 * Owner\AdminDashboardController, Services\ChatService and the user
 * ChatController — any Staff:: call 500d with "Class not found".
 * Login-capable vendor staff are Owners (parent_id != 0); this model is
 * the non-login staff roster, whose real name column is `name`.
 */
class Staff extends Model
{
    use CurrentOwner;

    protected $table = 'staff';

    protected $guarded = ['id'];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function role()
    {
        return $this->belongsTo(HrmPosition::class, 'hrm_position_id');
    }

    public function department()
    {
        return $this->belongsTo(HrmDepartment::class, 'hrm_department_id');
    }
}
