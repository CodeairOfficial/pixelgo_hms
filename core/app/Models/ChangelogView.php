<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChangelogView extends Model
{
    use HasFactory;

    protected $fillable = [
        'changelog_id',
        'user_id',
        'user_type',
        'popup_viewed',
        'full_changelog_viewed',
        'first_viewed_at',
        'last_viewed_at',
    ];

    protected $casts = [
        'popup_viewed' => 'boolean',
        'full_changelog_viewed' => 'boolean',
        'first_viewed_at' => 'datetime',
        'last_viewed_at' => 'datetime',
    ];

    /**
     * Get the changelog that was viewed
     */
    public function changelog(): BelongsTo
    {
        return $this->belongsTo(Changelog::class);
    }

    /**
     * Get the admin user who viewed the changelog
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'user_id');
    }

    /**
     * Get the owner user who viewed the changelog
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class, 'user_id');
    }

    /**
     * Get the user who viewed the changelog (polymorphic accessor)
     */
    public function getUserAttribute()
    {
        if ($this->user_type === 'admin') {
            return $this->admin;
        } elseif ($this->user_type === 'owner') {
            return $this->owner;
        }
        
        return null;
    }

    /**
     * Scope for admin views
     */
    public function scopeAdminViews($query)
    {
        return $query->where('user_type', 'admin');
    }

    /**
     * Scope for owner views
     */
    public function scopeOwnerViews($query)
    {
        return $query->where('user_type', 'owner');
    }

    /**
     * Scope for popup views
     */
    public function scopePopupViewed($query)
    {
        return $query->where('popup_viewed', true);
    }

    /**
     * Scope for full changelog views
     */
    public function scopeFullViewed($query)
    {
        return $query->where('full_changelog_viewed', true);
    }
}