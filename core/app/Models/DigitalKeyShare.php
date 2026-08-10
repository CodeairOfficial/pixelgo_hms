<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalKeyShare extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'shared_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function digitalKey()
    {
        return $this->belongsTo(DigitalKey::class);
    }

    public function sharedBy()
    {
        return $this->belongsTo(User::class, 'shared_by');
    }
}