<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExciseDailyRegister extends Model
{
    use HasFactory;

    protected $table = 'excise_daily_registers';

    protected $fillable = [
        'owner_id',
        'outlet_id',
        'date',
        'bar_item_id',
        'item_name',
        'opening_bottles',
        'opening_ml',
        'dispensed_ml',
        'closing_bottles',
        'closing_ml',
        'wastage_ml',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
