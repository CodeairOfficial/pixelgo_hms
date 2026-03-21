<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarOrder extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    public function items()
    {
        return $this->hasMany(BarOrderItem::class, 'bar_order_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
