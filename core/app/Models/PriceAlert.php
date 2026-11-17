<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceAlert extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_TRIGGERED = 'triggered';
    public const STATUS_EXPIRED = 'expired';

    protected $casts = [
        'target_price' => 'decimal:2',
        'last_checked_price' => 'decimal:2',
        'check_in' => 'date',
        'check_out' => 'date',
        'notified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }
}
