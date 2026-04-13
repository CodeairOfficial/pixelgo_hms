<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarItem extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    public function barCategory()
    {
        return $this->belongsTo(\App\Models\Bar\BarCategory::class, 'category_id');
    }

    public function variants()
    {
        return $this->hasMany(\App\Models\Bar\BarVariant::class, 'item_id');
    }
}
