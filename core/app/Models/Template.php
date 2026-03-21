<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'thumbnail_url',
        'preview_url',
        'category',
        'tags',
        'color_palette',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'color_palette' => 'array', // Assuming it's JSON or array
    ];
}
