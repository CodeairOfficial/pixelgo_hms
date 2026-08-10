<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DigitalKeyAccessLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'digital_key_id',
        'booking_id',
        'room_id',
        'guest_id',
        'access_method',
        'device_id',
        'device_type',
        'ip_address',
        'location',
        'access_granted',
        'failure_reason',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'access_granted' => 'boolean',
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get the digital key associated with this access log.
     */
    public function digitalKey()
    {
        return $this->belongsTo(DigitalKey::class);
    }

    /**
     * Get the booking associated with this access log.
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the room associated with this access log.
     */
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Get the guest associated with this access log.
     */
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * Scope a query to only include successful access attempts.
     */
    public function scopeSuccessful($query)
    {
        return $query->where('access_granted', true);
    }

    /**
     * Scope a query to only include failed access attempts.
     */
    public function scopeFailed($query)
    {
        return $query->where('access_granted', false);
    }

    /**
     * Get the formatted failure reason.
     */
    public function getFormattedFailureReasonAttribute(): string
    {
        if ($this->access_granted) {
            return 'Access granted';
        }

        return match($this->failure_reason) {
            'invalid_key' => 'Invalid digital key',
            'expired' => 'Key has expired',
            'not_active' => 'Key is not active',
            'already_used' => 'Key has already been used',
            'outside_valid_time' => 'Access outside valid time window',
            'wrong_room' => 'Attempted access to wrong room',
            default => $this->failure_reason ?? 'Unknown error',
        };
    }

    /**
     * Get the access method in a human-readable format.
     */
    public function getAccessMethodFormattedAttribute(): string
    {
        return match($this->access_method) {
            'qr_scan' => 'QR Code Scan',
            'nfc_tap' => 'NFC Tap',
            'pin_entry' => 'PIN Entry',
            'mobile_app' => 'Mobile App',
            'web' => 'Web Interface',
            default => ucfirst(str_replace('_', ' ', $this->access_method)),
        };
    }
}