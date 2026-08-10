<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BedType extends Model
{
    protected $casts = [
        'business_modes' => 'array',
    ];
}
