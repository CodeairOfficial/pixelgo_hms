<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VipBottleLocker extends Model
{
    use HasFactory;

    protected $table = 'vip_bottle_lockers';

    protected $fillable = [
        'owner_id',
        'outlet_id',
        'guest_name',
        'guest_phone',
        'bottle_name',
        'capacity_ml',
        'remaining_ml',
        'locker_number',
        'expiry_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }
}
