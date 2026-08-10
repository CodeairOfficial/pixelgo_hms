<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SystemAlert extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'system_alerts';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'type',
        'severity',
        'title',
        'message',
        'category',
        'metadata',
        'resolved',
        'resolved_at',
        'resolved_by',
        'acknowledged',
        'acknowledged_at',
        'acknowledged_by',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'metadata' => 'array',
        'resolved' => 'boolean',
        'acknowledged' => 'boolean',
        'resolved_at' => 'datetime',
        'acknowledged_at' => 'datetime',
    ];

    /**
     * The attributes that should be mutated to dates.
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
        'resolved_at',
        'acknowledged_at',
    ];

    /**
     * Scope a query to only include unresolved alerts.
     */
    public function scopeUnresolved($query)
    {
        return $query->where('resolved', false);
    }

    /**
     * Scope a query to only include unacknowledged alerts.
     */
    public function scopeUnacknowledged($query)
    {
        return $query->where('acknowledged', false);
    }

    /**
     * Scope a query to only include alerts of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include alerts of a specific severity.
     */
    public function scopeOfSeverity($query, $severity)
    {
        return $query->where('severity', $severity);
    }

    /**
     * Scope a query to only include alerts of a specific category.
     */
    public function scopeOfCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope a query to only include recent alerts (last 24 hours).
     */
    public function scopeRecent($query)
    {
        return $query->where('created_at', '>=', now()->subDay());
    }

    /**
     * Scope a query to only include critical alerts.
     */
    public function scopeCritical($query)
    {
        return $query->where('severity', 'CRITICAL');
    }

    /**
     * Scope a query to only include warning alerts.
     */
    public function scopeWarning($query)
    {
        return $query->where('severity', 'WARNING');
    }

    /**
     * Mark the alert as acknowledged.
     */
    public function acknowledge($userId = null)
    {
        $this->update([
            'acknowledged' => true,
            'acknowledged_at' => now(),
            'acknowledged_by' => $userId,
        ]);
    }

    /**
     * Mark the alert as resolved.
     */
    public function resolve($userId = null)
    {
        $this->update([
            'resolved' => true,
            'resolved_at' => now(),
            'resolved_by' => $userId,
        ]);
    }

    /**
     * Reopen a resolved alert.
     */
    public function reopen()
    {
        $this->update([
            'resolved' => false,
            'resolved_at' => null,
            'resolved_by' => null,
        ]);
    }

    /**
     * Get the alert age in minutes.
     */
    public function getAgeInMinutesAttribute()
    {
        return $this->created_at->diffInMinutes(now());
    }

    /**
     * Get the alert age in hours.
     */
    public function getAgeInHoursAttribute()
    {
        return $this->created_at->diffInHours(now());
    }

    /**
     * Check if the alert is stale (older than 24 hours and unresolved).
     */
    public function getIsStaleAttribute()
    {
        return !$this->resolved && $this->created_at->diffInHours(now()) > 24;
    }

    /**
     * Get formatted metadata for display.
     */
    public function getFormattedMetadataAttribute()
    {
        $metadata = $this->metadata ?? [];
        
        if (empty($metadata)) {
            return 'No additional metadata';
        }

        $formatted = [];
        foreach ($metadata as $key => $value) {
            if (is_array($value)) {
                $value = json_encode($value, JSON_PRETTY_PRINT);
            }
            $formatted[] = "<strong>" . ucfirst(str_replace('_', ' ', $key)) . ":</strong> " . $value;
        }

        return implode('<br>', $formatted);
    }

    /**
     * Get the severity badge class.
     */
    public function getSeverityBadgeClassAttribute()
    {
        return match($this->severity) {
            'CRITICAL' => 'badge-danger',
            'WARNING' => 'badge-warning',
            'INFO' => 'badge-info',
            default => 'badge-secondary',
        };
    }

    /**
     * Get the severity icon.
     */
    public function getSeverityIconAttribute()
    {
        return match($this->severity) {
            'CRITICAL' => '🔴',
            'WARNING' => '🟡',
            'INFO' => '🔵',
            default => '⚪',
        };
    }

    /**
     * Get statistics for alerts.
     */
    public static function getStatistics($period = '24h')
    {
        $startDate = match($period) {
            '1h' => now()->subHour(),
            '6h' => now()->subHours(6),
            '24h' => now()->subDay(),
            '7d' => now()->subDays(7),
            '30d' => now()->subDays(30),
            default => now()->subDay(),
        };

        $total = self::where('created_at', '>=', $startDate)->count();
        $critical = self::where('created_at', '>=', $startDate)->critical()->count();
        $warning = self::where('created_at', '>=', $startDate)->warning()->count();
        $resolved = self::where('created_at', '>=', $startDate)->where('resolved', true)->count();
        $unresolved = self::where('created_at', '>=', $startDate)->unresolved()->count();

        $categories = self::where('created_at', '>=', $startDate)
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->get()
            ->pluck('count', 'category')
            ->toArray();

        $trend = self::getTrendData($startDate);

        return [
            'period' => $period,
            'total_alerts' => $total,
            'critical_alerts' => $critical,
            'warning_alerts' => $warning,
            'resolved_alerts' => $resolved,
            'unresolved_alerts' => $unresolved,
            'resolution_rate' => $total > 0 ? round(($resolved / $total) * 100, 2) : 100,
            'categories' => $categories,
            'trend' => $trend,
            'start_date' => $startDate->format('Y-m-d H:i:s'),
            'end_date' => now()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Get trend data for alerts over time.
     */
    private static function getTrendData($startDate)
    {
        $trend = [];
        $current = $startDate->copy();
        
        // Group by hour for the last 24 hours, by day for longer periods
        $interval = $startDate->diffInHours(now()) <= 24 ? 'hour' : 'day';
        
        while ($current <= now()) {
            $next = $interval === 'hour' ? $current->copy()->addHour() : $current->copy()->addDay();
            
            $count = self::whereBetween('created_at', [$current, $next])->count();
            
            $trend[] = [
                'period' => $current->format($interval === 'hour' ? 'Y-m-d H:00' : 'Y-m-d'),
                'count' => $count,
                'critical_count' => self::whereBetween('created_at', [$current, $next])->critical()->count(),
                'warning_count' => self::whereBetween('created_at', [$current, $next])->warning()->count(),
            ];
            
            $current = $next;
        }

        return $trend;
    }

    /**
     * Get the user who acknowledged the alert.
     */
    public function acknowledgedBy()
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    /**
     * Get the user who resolved the alert.
     */
    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    /**
     * Get related alerts (same category, recent).
     */
    public function relatedAlerts($limit = 5)
    {
        return self::where('category', $this->category)
            ->where('id', '!=', $this->id)
            ->where('created_at', '>=', now()->subDay())
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Create a new alert.
     */
    public static function createAlert(array $data)
    {
        return self::create([
            'type' => $data['type'] ?? 'system',
            'severity' => $data['severity'] ?? 'INFO',
            'title' => $data['title'] ?? 'System Alert',
            'message' => $data['message'] ?? '',
            'category' => $data['category'] ?? 'general',
            'metadata' => $data['metadata'] ?? [],
            'resolved' => false,
            'acknowledged' => false,
        ]);
    }

    /**
     * Clean up old resolved alerts.
     */
    public static function cleanupOldAlerts($days = 30)
    {
        $deleted = self::where('resolved', true)
            ->where('created_at', '<', now()->subDays($days))
            ->delete();

        return $deleted;
    }
}