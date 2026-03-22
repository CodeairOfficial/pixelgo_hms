<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarOrderItem extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function order()
    {
        return $this->belongsTo(BarOrder::class, 'bar_order_id');
    }

    public function item()
    {
        return $this->belongsTo(BarItem::class, 'bar_item_id');
    }
}
