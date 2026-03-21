<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantOrderItem extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_order_items';

    protected $guarded = ['id'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(RestaurantOrder::class, 'order_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(RestaurantItem::class, 'item_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(RestaurantItemVariant::class, 'variant_id');
    }
}