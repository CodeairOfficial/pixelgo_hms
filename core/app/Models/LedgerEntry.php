<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LedgerEntry extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'account_id', 'entry_date', 'entry_type', 'category',
        'cash_box_type', 'amount', 'description', 'reference',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'amount' => 'float',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(LedgerAccount::class, 'account_id');
    }
}
