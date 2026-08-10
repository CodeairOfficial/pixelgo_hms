<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BusinessOutlet;

class Pass extends Model
{
    use HasFactory;

    protected $table = 'passes';

    protected $fillable = [
        'owner_id',
        'outlet_id',
        'module_type',
        'pass_code',
        'token_hash',
        'pass_type',
        'guest_name',
        'guest_phone',
        'original_balance',
        'remaining_balance',
        'valid_from',
        'valid_until',
        'is_expired',
        'is_cross_outlet',
        'metadata',
    ];

    protected $casts = [
        'original_balance' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_expired' => 'boolean',
        'is_cross_outlet' => 'boolean',
        'metadata' => 'array',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_expired', false)
            ->where(function ($q) {
                $q->whereNull('valid_until')
                  ->orWhere('valid_until', '>=', now());
            });
    }

    public function scopeExpired($query)
    {
        return $query->where('is_expired', true)
            ->orWhere(function ($q) {
                $q->whereNotNull('valid_until')
                  ->where('valid_until', '<', now());
            });
    }
}
