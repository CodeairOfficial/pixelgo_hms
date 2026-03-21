<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantTable extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_tables';

    protected $guarded = ['id'];

    public function area(): BelongsTo
    {
        return $this->belongsTo(RestaurantArea::class, 'area_id');
    }
}