<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventPackage extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    public function venue()
    {
        return $this->belongsTo(EventVenue::class, 'venue_id');
    }
}
