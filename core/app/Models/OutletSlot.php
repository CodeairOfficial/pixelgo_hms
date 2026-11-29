<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutletSlot extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'seats' => 'integer',
        'is_active' => 'boolean',
    ];

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
