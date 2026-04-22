<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobileCheckinCheckoutLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'guest_id',
        'room_id',
        'action',
        'action_time',
        'method',
        'device_id',
        'device_type',
        'ip_address',
        'location',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'action_time' => 'datetime',
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get the booking associated with this log.
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the guest associated with this log.
     */
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * Get the room associated with this log.
     */
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Scope a query to only include check-in actions.
     */
    public function scopeCheckins($query)
    {
        return $query->where('action', 'checkin');
    }

    /**
     * Scope a query to only include check-out actions.
     */
    public function scopeCheckouts($query)
    {
        return $query->where('action', 'checkout');
    }

    /**
     * Scope a query to only include mobile app actions.
     */
    public function scopeMobileApp($query)
    {
        return $query->where('method', 'mobile_app');
    }

    /**
     * Get the action in a human-readable format.
     */
    public function getActionFormattedAttribute(): string
    {
        return match($this->action) {
            'checkin' => 'Check-in',
            'checkout' => 'Check-out',
            'early_checkin' => 'Early Check-in',
            'late_checkout' => 'Late Check-out',
            default => ucfirst(str_replace('_', ' ', $this->action)),
        };
    }

    /**
     * Get the method in a human-readable format.
     */
    public function getMethodFormattedAttribute(): string
    {
        return match($this->method) {
            'mobile_app' => 'Mobile App',
            'web' => 'Web Portal',
            'front_desk' => 'Front Desk',
            'kiosk' => 'Self-service Kiosk',
            default => ucfirst(str_replace('_', ' ', $this->method)),
        };
    }

    /**
     * Record a mobile check-in.
     */
    public static function recordCheckin(Booking $booking, array $data = []): self
    {
        return self::create([
            'booking_id' => $booking->id,
            'guest_id' => $booking->guest_id,
            'room_id' => $booking->room_id,
            'action' => 'checkin',
            'action_time' => now(),
            'method' => 'mobile_app',
            'device_id' => $data['device_id'] ?? null,
            'device_type' => $data['device_type'] ?? null,
            'ip_address' => $data['ip_address'] ?? request()->ip(),
            'location' => $data['location'] ?? null,
            'metadata' => array_merge($data['metadata'] ?? [], [
                'booking_reference' => $booking->booking_reference,
                'room_number' => $booking->room->room_number ?? null,
                'guest_name' => $booking->guest->name ?? null,
            ]),
        ]);
    }

    /**
     * Record a mobile check-out.
     */
    public static function recordCheckout(Booking $booking, array $data = []): self
    {
        return self::create([
            'booking_id' => $booking->id,
            'guest_id' => $booking->guest_id,
            'room_id' => $booking->room_id,
            'action' => 'checkout',
            'action_time' => now(),
            'method' => 'mobile_app',
            'device_id' => $data['device_id'] ?? null,
            'device_type' => $data['device_type'] ?? null,
            'ip_address' => $data['ip_address'] ?? request()->ip(),
            'location' => $data['location'] ?? null,
            'metadata' => array_merge($data['metadata'] ?? [], [
                'booking_reference' => $booking->booking_reference,
                'room_number' => $booking->room->room_number ?? null,
                'guest_name' => $booking->guest->name ?? null,
                'stay_duration' => $booking->check_in->diffInDays($booking->check_out),
            ]),
        ]);
    }
}