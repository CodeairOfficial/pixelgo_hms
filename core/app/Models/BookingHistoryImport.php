<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class BookingHistoryImport extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'source', 'filename', 'rows_total',
        'rows_imported', 'rows_skipped', 'errors', 'status',
    ];

    protected $casts = ['errors' => 'array'];
}
