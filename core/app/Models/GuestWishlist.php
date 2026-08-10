<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestWishlist extends Model
{
    protected $table = 'guest_wishlist';

    public $timestamps = false;

    protected $fillable = ['guest_account_id', 'hotel_id'];

    public function guest(): BelongsTo
    {
        return $this->belongsTo(GuestAccount::class, 'guest_account_id');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }
}