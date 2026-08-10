<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class RestaurantArea extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_areas';

    protected $guarded = ['id'];
}