<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;

class RestaurantTableReservation extends Model
{
    public const STATUS_PENDING   = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'owner_id',
        'outlet_id',
        'table_id',
        'user_id',
        'guest_name',
        'guest_phone',
        'party_size',
        'reservation_date',
        'start_time',
        'end_time',
        'status',
        'expires_at',
        'notes',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'expires_at'       => 'datetime',
    ];

    public function table()
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }
}
