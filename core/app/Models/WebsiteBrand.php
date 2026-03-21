<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteBrand extends Model
{
    protected $table = 'website_brands';

    protected $fillable = [
        'owner_id', 'hotel_id', 'name', 'image', 'position', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('position');
    }
}
