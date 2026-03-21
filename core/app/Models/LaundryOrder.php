<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class LaundryOrder extends Model
{
    use CurrentOwner;
    protected $table = 'hk_laundry_orders';
    protected $guarded = ['id'];
    protected $casts = [
        'order_date' => 'datetime',
        'delivery_date' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(LaundryOrderItem::class, 'laundry_order_id');
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class, 'guest_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
}
