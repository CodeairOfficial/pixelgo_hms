<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantItem extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_items';

    protected $guarded = ['id'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(RestaurantCategory::class, 'category_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(RestaurantGroup::class, 'group_id');
    }

    public function variants()
    {
        return $this->hasMany(RestaurantItemVariant::class, 'item_id');
    }
}