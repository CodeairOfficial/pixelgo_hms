<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeaturePurchaseLog extends Model
{
    protected $fillable = [
        'owner_id', 'feature_id', 'quantity', 'amount', 'deposit_id', 'status', 'meta'
    ];
    
    protected $casts = [
        'meta' => 'array',
    ];
}
