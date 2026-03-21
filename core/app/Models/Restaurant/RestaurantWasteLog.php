<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantWasteLog extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_waste_logs';

    protected $guarded = ['id'];

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(RestaurantInventoryItem::class, 'inventory_item_id');
    }
}