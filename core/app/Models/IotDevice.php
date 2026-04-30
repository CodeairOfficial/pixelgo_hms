<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IotDevice extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'settings' => 'array',
        'is_online' => 'boolean',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}