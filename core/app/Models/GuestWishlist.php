<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestWishlist extends Model
{
    protected $table = 'guest_wishlist';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'guest_id',
        'hotel_id',
        'outlet_id',
        'room_type_id',
        'added_at',
    ];

    protected $casts = [
        'added_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class, 'guest_id');
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }
}
