<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;

class HousekeepingProduct extends Model
{
    use CurrentOwner;
    protected $table = 'hk_products';
    protected $guarded = ['id'];
}
