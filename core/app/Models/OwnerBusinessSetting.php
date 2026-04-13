<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerBusinessSetting extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];
}
