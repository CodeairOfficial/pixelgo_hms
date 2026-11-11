<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerPaymentGateway extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Group 1 (FA-106): gateway credentials are stored in the `credentials`
    // column and must never serialize into API responses. Owner-side reads
    // that need the values (the vendor app pre-fills its gateway form from
    // them) must call ->makeVisible('credentials') explicitly.
    protected $hidden = ['credentials'];

    protected $casts = [
        'credentials' => 'array',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}
