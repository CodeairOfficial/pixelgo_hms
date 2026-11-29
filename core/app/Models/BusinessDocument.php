<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessDocument extends Model
{
    use HasFactory;

    // E7: the owner document flow writes/queries owner_id (added by the
    // S5 reconciliation migration); vendor_id is the other key.
    protected $fillable = [
        'owner_id',
        'vendor_id',
        'document_type',
        'document_number',
        'file_path',
        'status',
        'rejection_reason',
    ];
}
