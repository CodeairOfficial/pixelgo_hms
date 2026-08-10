<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventVenue extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(BusinessOutlet::class);
    }
}
