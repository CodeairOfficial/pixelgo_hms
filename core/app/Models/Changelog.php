<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Changelog extends Model
{
    use HasFactory;

    protected $fillable = [
        'version',
        'title',
        'summary',
        'content',
        'features_added',
        'features_fixed',
        'features_improved',
        'technical_details',
        'impact_details',
        'type',
        'status',
        'show_popup',
        'is_critical',
        'release_date',
        'created_by',
    ];

    protected $casts = [
        'show_popup' => 'boolean',
        'is_critical' => 'boolean',
        'release_date' => 'date',
        'features_added' => 'array',
        'features_fixed' => 'array',
        'features_improved' => 'array',
        'technical_details' => 'array',
        'impact_details' => 'array',
    ];

    protected $dates = [
        'release_date',
        'created_at',
        'updated_at',
    ];

    /**
     * Get the admin who created this changelog
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    /**
     * Get all views for this changelog
     */
    public function views(): HasMany
    {
        return $this->hasMany(ChangelogView::class);
    }

    /**
     * Get admin views for this changelog
     */
    public function adminViews(): HasMany
    {
        return $this->hasMany(ChangelogView::class)->where('user_type', 'admin');
    }

    /**
     * Get owner views for this changelog
     */
    public function ownerViews(): HasMany
    {
        return $this->hasMany(ChangelogView::class)->where('user_type', 'owner');
    }

    /**
     * Get changelog views (alias for views relationship)
     */
    public function changelog_views(): HasMany
    {
        return $this->hasMany(ChangelogView::class);
    }

    /**
     * Scope for published changelogs
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for changelogs that should show popup
     */
    public function scopeWithPopup($query)
    {
        return $query->where('show_popup', true);
    }

    /**
     * Scope for critical changelogs
     */
    public function scopeCritical($query)
    {
        return $query->where('is_critical', true);
    }

    /**
     * Scope for recent changelogs
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('release_date', '>=', now()->subDays($days));
    }

    /**
     * Get the latest published changelog
     */
    public static function getLatest()
    {
        return static::published()
            ->orderBy('release_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->first();
    }

    /**
     * Get changelogs that user hasn't viewed yet
     */
    public static function getUnviewedForUser($userId, $userType)
    {
        return static::published()
            ->withPopup()
            ->whereDoesntHave('views', function ($query) use ($userId, $userType) {
                $query->where('user_id', $userId)
                    ->where('user_type', $userType)
                    ->where('popup_viewed', true);
            })
            ->orderBy('release_date', 'desc')
            ->get();
    }

    /**
     * Check if user has viewed this changelog
     */
    public function hasBeenViewedBy($userId, $userType)
    {
        return $this->views()
            ->where('user_id', $userId)
            ->where('user_type', $userType)
            ->where('popup_viewed', true)
            ->exists();
    }

    /**
     * Mark as viewed by user
     */
    public function markAsViewedBy($userId, $userType, $fullView = false)
    {
        return ChangelogView::updateOrCreate(
            [
                'changelog_id' => $this->id,
                'user_id' => $userId,
                'user_type' => $userType,
            ],
            [
                'popup_viewed' => true,
                'full_changelog_viewed' => $fullView,
                'first_viewed_at' => now(),
                'last_viewed_at' => now(),
            ]
        );
    }

    /**
     * Get formatted version for display
     */
    public function getFormattedVersionAttribute()
    {
        // Check if version already starts with 'v'
        return str_starts_with($this->version, 'v') ? $this->version : 'v' . $this->version;
    }

    /**
     * Get criticality for display
     */
    public function getCriticalityAttribute()
    {
        return $this->is_critical ? 'critical' : 'normal';
    }

    /**
     * Get type badge class for UI
     */
    public function getTypeBadgeClassAttribute()
    {
        return match ($this->type) {
            'major' => 'badge-danger',
            'minor' => 'badge-primary',
            'patch' => 'badge-success',
            'hotfix' => 'badge-dark',
            default => 'badge-secondary',
        };
    }

    /**
     * Get status badge class for UI
     */
    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            'published' => 'badge-success',
            'draft' => 'badge-warning',
            'archived' => 'badge-secondary',
            default => 'badge-light',
        };
    }

    /**
     * Get summary for popup display
     */
    public function getPopupSummaryAttribute()
    {
        if ($this->summary) {
            return $this->summary;
        }

        // Generate summary from features if no summary provided
        $summary = [];
        
        if ($this->features_added && count($this->features_added) > 0) {
            $summary[] = count($this->features_added) . ' new features added';
        }
        
        if ($this->features_fixed && count($this->features_fixed) > 0) {
            $summary[] = count($this->features_fixed) . ' issues fixed';
        }
        
        if ($this->features_improved && count($this->features_improved) > 0) {
            $summary[] = count($this->features_improved) . ' improvements made';
        }

        return implode(', ', $summary) ?: 'Various updates and improvements';
    }
}