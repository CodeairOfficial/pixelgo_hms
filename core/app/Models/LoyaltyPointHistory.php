<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class LoyaltyPointHistory extends Model
{
    use CurrentOwner;

    protected $guarded = ['id'];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }
}
