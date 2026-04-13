<?php

namespace App\Models\Bar;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarStockLog extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    public function item()
    {
        return $this->belongsTo(\App\Models\BarItem::class, 'item_id');
    }
}
