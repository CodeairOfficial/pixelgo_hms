<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantItemRecipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'inventory_item_id',
        'consumption_qty',
    ];

    public function item()
    {
        return $this->belongsTo(RestaurantItem::class, 'item_id');
    }

    public function inventoryItem()
    {
        return $this->belongsTo(RestaurantInventoryItem::class, 'inventory_item_id');
    }
}
