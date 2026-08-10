<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerFeature extends Model
{
    protected $fillable = [
        'owner_id', 'feature_id', 'quantity', 'active', 'activated_at', 'expires_at'
    ];
}
