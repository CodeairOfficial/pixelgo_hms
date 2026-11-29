<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerPaymentGateway extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Group 10 (G2/FA-289): gateway credentials are stored encrypted.
    // The 2026_11_12_000004 migration re-encrypts every existing
    // plaintext row in place (query builder + Crypt, so it works
    // regardless of this cast). Reads return the decrypted array;
    // writes encrypt automatically. $hidden (Group 1, FA-106) stays:
    // credentials never serialize into API responses unless the
    // caller explicitly makeVisible()s them.
    protected $hidden = ['credentials'];

    protected $casts = [
        'credentials' => 'encrypted:array',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}
