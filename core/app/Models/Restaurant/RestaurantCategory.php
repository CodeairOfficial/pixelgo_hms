<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class RestaurantCategory extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_categories';

    protected $guarded = ['id'];
}