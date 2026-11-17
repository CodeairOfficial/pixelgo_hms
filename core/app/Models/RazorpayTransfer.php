<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RazorpayTransfer extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    /** Phase 8: the booking this transfer settles (entity id). */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
