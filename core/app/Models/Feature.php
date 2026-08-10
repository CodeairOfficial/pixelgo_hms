<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $fillable = [
        'code', 'name', 'description', 'price_amount', 'unit_label', 'enabled'
    ];
}
