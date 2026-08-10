<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Sprint 6.2 — daily brand-wise excise stock register row. See the
 * migration for the column-level contract.
 */
class ExciseStockRegister extends Model
{
    use HasFactory;

    protected $table = 'excise_stock_registers';

    protected $guarded = ['id'];

    protected $casts = [
        'register_date'       => 'date',
        'submitted_to_excise' => 'boolean',
        'submitted_at'        => 'datetime',
    ];

    public function barItem()
    {
        return $this->belongsTo(BarItem::class);
    }
}
