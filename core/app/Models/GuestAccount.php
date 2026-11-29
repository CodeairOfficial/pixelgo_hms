<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * LEGACY identity — DEPRECATED 2026-11-13 (GuestAccount-vs-Guest
 * unification). New vendor-site registrations write App\Models\Guest,
 * the model the `guest` guard resolves; the live rows were merged into
 * `guests` (migration 2026_11_13_000001 + GuestIdentityMerger). This
 * table is kept as an archive only — do not create new rows from it,
 * and do not log a GuestAccount into the `guest` guard (its provider
 * resolves Guest, so the session would load the wrong row).
 */
class GuestAccount extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes;

    protected $table = 'guest_accounts';

    protected $fillable = [
        'owner_id', 'hotel_id', 'outlet_id', 'module_type', 'firstname', 'lastname', 'email', 'phone',
        'password', 'profile_image', 'bio', 'email_verified_at',
        'phone_verified_at', 'last_login_at', 'last_login_ip', 'is_active'
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected $appends = ['full_name'];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'guest_account_id');
    }

    // C3: preferences()/wishlist() were removed — guest_preferences and
    // guest_wishlist are keyed by guest_id since the 2026-11-13
    // GuestAccount-vs-Guest unification, and this legacy archive table
    // has no guest_id. The live relations are Guest::preferences() /
    // Guest::wishlist().

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class, 'guest_email', 'email');
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->firstname . ' ' . ($this->lastname ?? ''));
    }

    public function markAsOnline(): self
    {
        $this->update([
            'last_login_at' => now(),
            'last_login_ip' => request()->ip(),
        ]);

        return $this;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByHotel($query, $hotelId)
    {
        return $query->where('hotel_id', $hotelId);
    }

    public function scopeByOutlet($query, $outletId)
    {
        return $query->where('outlet_id', $outletId);
    }

    public function scopeByModule($query, $module)
    {
        return $query->where('module_type', $module);
    }

    public function scopeByOwner($query, $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    /**
     * Get the business context string: vendor > business_model > outlet
     */
    public function getBusinessContextAttribute(): string
    {
        $parts = [];
        if ($this->owner) $parts[] = $this->owner->fullname;
        if ($this->module_type) $parts[] = ucfirst($this->module_type);
        if ($this->outlet) $parts[] = $this->outlet->display_name;
        return implode(' > ', $parts) ?: 'N/A';
    }
}
