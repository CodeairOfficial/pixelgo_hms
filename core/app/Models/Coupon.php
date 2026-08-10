<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BusinessOutlet;

class Coupon extends Model
{
    use HasFactory;

    protected $table = 'coupons';

    protected $fillable = [
        'owner_id',
        'outlet_id',
        'code',
        'discount_type',
        'discount_amount',
        'min_order_amount',
        'max_discount_amount',
        'valid_from',
        'valid_until',
        'usage_limit',
        'used_count',
        'is_active',
    ];

    protected $casts = [
        'discount_amount' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    public function redemptions()
    {
        return $this->hasMany(CouponRedemption::class, 'coupon_id');
    }

    public function isValidForOrder(float $orderAmount, ?int $outletId = null): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->outlet_id && $outletId && $this->outlet_id != $outletId) {
            return false;
        }

        if ($this->valid_from && now()->lt($this->valid_from)) {
            return false;
        }

        if ($this->valid_until && now()->gt($this->valid_until)) {
            return false;
        }

        if ($this->usage_limit > 0 && $this->used_count >= $this->usage_limit) {
            return false;
        }

        if ($orderAmount < $this->min_order_amount) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(float $orderAmount): float
    {
        if ($this->discount_type === 'percentage') {
            $discount = ($orderAmount * $this->discount_amount) / 100;
            if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
                $discount = $this->max_discount_amount;
            }
            return round($discount, 2);
        }

        return round(min($this->discount_amount, $orderAmount), 2);
    }
}
