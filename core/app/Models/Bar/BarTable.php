<?php

namespace App\Models\Bar;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarTable extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];
}
