<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Restaurant\RestaurantOrderPayment;
use App\Models\Guest;

class RestaurantOrder extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_orders';

    protected $guarded = ['id'];

    public function items(): HasMany
    {
        return $this->hasMany(RestaurantOrderItem::class, 'order_id');
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(RestaurantOrderPayment::class, 'order_id');
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class, 'guest_id');
    }
}
