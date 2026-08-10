<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResortActivity extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // ── Relationships ───────────────────────────────────────────────

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function bookingActivities()
    {
        return $this->hasMany(ResortBookingActivity::class, 'resort_activity_id');
    }

    // ── Scopes ──────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
