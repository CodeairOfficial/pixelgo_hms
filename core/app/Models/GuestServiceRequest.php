<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestServiceRequest extends Model
{
    protected $guarded = ['id'];

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function assignedStaff()
    {
        return $this->belongsTo(Owner::class, 'assigned_staff_id');
    }

    public function scopeCurrentOwner($query)
    {
        return $query->where('owner_id', getOwnerParentId());
    }
}
