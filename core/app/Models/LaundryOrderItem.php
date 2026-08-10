<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaundryOrderItem extends Model
{
    protected $table = 'hk_laundry_order_items';
    protected $guarded = ['id'];

    public function order()
    {
        return $this->belongsTo(LaundryOrder::class, 'laundry_order_id');
    }

    public function product()
    {
        return $this->belongsTo(HousekeepingProduct::class, 'product_id');
    }
}
