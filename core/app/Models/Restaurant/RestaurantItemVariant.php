<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantItemVariant extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_item_variants';

    protected $guarded = ['id'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(RestaurantItem::class, 'item_id');
    }
}