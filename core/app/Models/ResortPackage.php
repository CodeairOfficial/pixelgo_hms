<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResortPackage extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    protected $casts = [
        'inclusions' => 'array',
        'price'      => 'decimal:2',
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

    public function bookings()
    {
        return $this->hasMany(ResortBooking::class, 'resort_package_id');
    }

    public function activities()
    {
        return $this->belongsToMany(ResortActivity::class, 'resort_package_activities', 'resort_package_id', 'resort_activity_id');
    }

    // ── Scopes ──────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeDayOuting($query)
    {
        return $query->where('type', 'day_outing');
    }

    public function scopeOvernight($query)
    {
        return $query->where('type', 'overnight');
    }

    // ── Accessors ───────────────────────────────────────────────────

    public function getTypeLabelAttribute()
    {
        return $this->type === 'overnight' ? 'Overnight Stay' : 'Day Outing';
    }

    public function getTypeBadgeAttribute()
    {
        return $this->type === 'overnight' ? 'badge--info' : 'badge--success';
    }
}
