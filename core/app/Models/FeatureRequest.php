<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureRequest extends Model
{
    public const STATUSES = ['new', 'under_review', 'planned', 'in_progress', 'shipped', 'declined'];

    protected $fillable = [
        'owner_id', 'hotel_name', 'contact_name', 'contact_email', 'title',
        'description', 'category', 'status', 'votes', 'staff_note', 'shipped_at',
    ];

    protected $casts = ['shipped_at' => 'datetime'];
}
