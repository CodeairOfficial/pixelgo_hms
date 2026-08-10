<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class RestaurantGroup extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_groups';

    protected $guarded = ['id'];
}