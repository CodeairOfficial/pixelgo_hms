<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteNewsletterSubscriber extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'subscribed_at' => 'datetime',
        'unsubscribed_at' => 'datetime',
    ];
}
