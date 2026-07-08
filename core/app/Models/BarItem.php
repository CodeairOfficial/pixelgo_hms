<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarItem extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    /**
     * Sprint 6.1 (G3) — `pour_sizes` is a JSON column holding the legal
     * pour values for the POS dropdown, e.g. [30, 60, 90] for spirits.
     * Cast to array so reads come back parsed and writes JSON-encode for free.
     */
    protected $casts = [
        'pour_sizes' => 'array',
    ];

    public function barCategory()
    {
        return $this->belongsTo(\App\Models\Bar\BarCategory::class, 'category_id');
    }

    public function variants()
    {
        return $this->hasMany(\App\Models\Bar\BarVariant::class, 'item_id');
    }
}
