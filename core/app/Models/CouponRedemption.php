<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponRedemption extends Model
{
    use HasFactory;

    protected $table = 'coupon_redemptions';

    protected $fillable = [
        'coupon_id',
        'owner_id',
        'outlet_id',
        'order_type',
        'order_id',
        'order_amount',
        'discount_applied',
        'guest_phone',
    ];

    protected $casts = [
        'order_amount' => 'decimal:2',
        'discount_applied' => 'decimal:2',
    ];

    public function coupon()
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }
}
