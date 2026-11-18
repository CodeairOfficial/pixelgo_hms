<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class HousekeepingTask extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id','hotel_id','room_id','floor','type','title','instructions','priority','status','scheduled_for','created_by','assigned_staff_id','completed_at'
    ];

    protected $casts = [
        'scheduled_for' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function assignedStaff()
    {
        return $this->belongsTo(Owner::class, 'assigned_staff_id');
    }

    public function staff()
    {
        return $this->assignedStaff();
    }
}
