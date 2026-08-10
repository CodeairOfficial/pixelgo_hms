<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerSubscription extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'expires_at' => 'datetime',
        'modes' => 'array',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function businessPlan()
    {
        return $this->belongsTo(BusinessPlan::class);
    }

    public function isActive()
    {
        return $this->status == 1 && ($this->expires_at == null || $this->expires_at->isFuture());
    }
}
