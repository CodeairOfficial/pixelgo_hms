<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class GuestAccount extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes;

    protected $table = 'guest_accounts';

    protected $fillable = [
        'owner_id', 'hotel_id', 'firstname', 'lastname', 'email', 'phone',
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

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'guest_account_id');
    }

    public function preferences(): HasOne
    {
        return $this->hasOne(GuestPreference::class);
    }

    public function wishlist(): HasMany
    {
        return $this->hasMany(GuestWishlist::class, 'guest_account_id');
    }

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
}