<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name', 'slug', 'price', 'duration_days', 'description', 'features', 'is_active',
        'max_hotels', 'hotel_features', 'restaurant_features', 'integration_features', 'allow_custom_domain', 'allow_guest_site', 'is_trial', 'trial_days'
    ];

    protected $casts = [
        'features' => 'array',
        'hotel_features' => 'array',
        'restaurant_features' => 'array',
        'integration_features' => 'array',
        'is_active' => 'boolean',
        'allow_custom_domain' => 'boolean',
        'allow_guest_site' => 'boolean',
        'is_trial' => 'boolean',
        'price' => 'decimal:2',
    ];
}
