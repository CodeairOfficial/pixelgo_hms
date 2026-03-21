<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteAnalytics extends Model
{
    protected $table = 'website_analytics';

    protected $fillable = [
        'owner_id', 'hotel_id', 'date', 'page_url', 'page_views',
        'unique_visitors', 'bounce_rate', 'avg_session_duration',
        'bookings_initiated', 'bookings_completed'
    ];

    protected $casts = [
        'date' => 'date',
        'bounce_rate' => 'float',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }
}