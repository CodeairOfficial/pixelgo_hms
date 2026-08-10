<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessPlan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'features' => 'array',
        'modes' => 'array',
    ];

    public function subscriptions()
    {
        return $this->hasMany(OwnerSubscription::class);
    }
}
