<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestCompanion extends Model
{
    use HasFactory;

    protected $fillable = [
        'guest_id',
        'name',
        'relation',
        'mobile',
        'id_proof_type',
        'id_proof_number'
    ];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }
}
