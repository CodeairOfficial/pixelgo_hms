<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResortBooking extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    // ── Status Constants ────────────────────────────────────────────
    const PENDING    = 0;
    const CONFIRMED  = 1;
    const CHECKED_IN = 2;
    const COMPLETED  = 3;
    const CANCELLED  = 4;
    const REFUNDED   = 5;
    const NO_SHOW    = 6;

    protected $casts = [
        'date'          => 'date',
        'checkout_date' => 'date',
        'arrived_at'    => 'datetime',
        'completed_at'  => 'datetime',
        'expires_at'    => 'datetime',
        'payment_settlement_snapshot' => 'array',
    ];

    // ── Relationships ───────────────────────────────────────────────

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function package()
    {
        return $this->belongsTo(ResortPackage::class, 'resort_package_id');
    }

    public function bookingActivities()
    {
        return $this->hasMany(ResortBookingActivity::class);
    }

    public function confirmedByStaff()
    {
        return $this->belongsTo(Owner::class, 'confirmed_by');
    }

    // ── Scopes ──────────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', self::PENDING);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', self::CONFIRMED);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::CONFIRMED, self::CHECKED_IN]);
    }

    public function scopeCheckedIn($query)
    {
        return $query->where('status', self::CHECKED_IN);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', self::COMPLETED);
    }

    public function scopeCancelled($query)
    {
        return $query->whereIn('status', [self::CANCELLED, self::REFUNDED]);
    }

    public function scopeNoShow($query)
    {
        return $query->where('status', self::NO_SHOW);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('date', now()->toDateString());
    }

    public function scopeUpcoming($query)
    {
        return $query->whereDate('date', '>', now()->toDateString())
                     ->whereDate('date', '<=', now()->addDays(7)->toDateString());
    }

    // ── Accessors ───────────────────────────────────────────────────

    /**
     * Smart status label — adapts based on package type:
     * Overnight: Check-In / Checked Out
     * Day Outing: Guest Arrived / Experience Completed
     */
    public function getStatusLabelAttribute()
    {
        $isOvernight = $this->is_overnight;

        return match ((int) $this->status) {
            self::PENDING    => 'Pending',
            self::CONFIRMED  => 'Confirmed',
            self::CHECKED_IN => $isOvernight ? 'Checked In' : 'Guest Arrived',
            self::COMPLETED  => $isOvernight ? 'Checked Out' : 'Experience Completed',
            self::CANCELLED  => 'Cancelled',
            self::REFUNDED   => 'Refunded',
            self::NO_SHOW    => 'No Show',
            default          => 'Unknown',
        };
    }

    /**
     * Bootstrap badge class for each status.
     */
    public function getStatusBadgeAttribute()
    {
        return match ((int) $this->status) {
            self::PENDING    => 'badge--warning',
            self::CONFIRMED  => 'badge--primary',
            self::CHECKED_IN => 'badge--info',
            self::COMPLETED  => 'badge--success',
            self::CANCELLED  => 'badge--danger',
            self::REFUNDED   => 'badge--dark',
            self::NO_SHOW    => 'badge--secondary',
            default          => 'badge--dark',
        };
    }

    /**
     * Smart action label for the next lifecycle step.
     */
    public function getNextActionLabelAttribute()
    {
        $isOvernight = $this->is_overnight;

        return match ((int) $this->status) {
            self::PENDING    => 'Confirm',
            self::CONFIRMED  => $isOvernight ? 'Check In' : 'Mark Arrived',
            self::CHECKED_IN => $isOvernight ? 'Check Out' : 'Complete',
            default          => null,
        };
    }

    /**
     * True if the associated package is an overnight package.
     */
    public function getIsOvernightAttribute()
    {
        return optional($this->package)->type === 'overnight';
    }

    /**
     * Amount still due.
     */
    public function getTotalDueAttribute()
    {
        return max(0, ($this->total_amount ?? 0) - ($this->paid_amount ?? 0));
    }

    /**
     * Display name for the guest (registered user or walk-in).
     */
    public function getGuestDisplayNameAttribute()
    {
        if ($this->user) {
            return $this->user->firstname . ' ' . $this->user->lastname;
        }
        return $this->guest_name ?? 'Walk-in Guest';
    }

    /**
     * Display phone for the guest.
     */
    public function getGuestDisplayPhoneAttribute()
    {
        if ($this->user) {
            return $this->user->mobile;
        }
        return $this->guest_phone;
    }

    /**
     * Display email for the guest.
     */
    public function getGuestDisplayEmailAttribute()
    {
        if ($this->user) {
            return $this->user->email;
        }
        return $this->guest_email;
    }

    // ── Helpers ──────────────────────────────────────────────────────

    /**
     * All available statuses with labels.
     */
    public static function statusMap()
    {
        return [
            self::PENDING    => 'Pending',
            self::CONFIRMED  => 'Confirmed',
            self::CHECKED_IN => 'Active',
            self::COMPLETED  => 'Completed',
            self::CANCELLED  => 'Cancelled',
            self::REFUNDED   => 'Refunded',
            self::NO_SHOW    => 'No Show',
        ];
    }
}
