<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use CurrentOwner;

    protected $fillable = ['owner_id', 'hotel_id', 'year', 'month', 'category', 'amount'];

    protected $casts = ['amount' => 'float'];
}
