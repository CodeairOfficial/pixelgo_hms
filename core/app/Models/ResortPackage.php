<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResortPackage extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];
    protected $casts = [
        'inclusions' => 'array',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}
