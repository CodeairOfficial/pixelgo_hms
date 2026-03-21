<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class RestaurantInventoryItem extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_inventory_items';

    protected $guarded = ['id'];
}