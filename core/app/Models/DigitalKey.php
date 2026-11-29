<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DigitalKey extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_active' => 'boolean',
        'is_used' => 'boolean',
    ];

    // The digital_keys table (migration 2026_04_21) keys off booking /
    // room / guest — there is no user_id column on it. Guests reach
    // their keys through their bookings (see Api\User\DigitalKeyController).
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function bookedRoom()
    {
        return $this->belongsTo(BookedRoom::class);
    }

    public function shares()
    {
        return $this->hasMany(DigitalKeyShare::class);
    }

    /**
     * Create a key for a booking. Called by DigitalKeyService; throws
     * when the booking has no room assigned yet (the service logs and
     * skips that key type). The raw value is returned on the model as
     * key_value once — only key_hash is usable for later validation.
     */
    public static function generateForBooking(Booking $booking, string $keyType = 'qr'): static
    {
        $bookedRoom = $booking->bookedRooms()->first();
        if (!$bookedRoom || !$bookedRoom->room_id) {
            throw new \Exception('No room assigned to booking ' . $booking->id);
        }

        $keyValue = $keyType === 'pin' ? (string) random_int(100000, 999999) : Str::random(32);

        $key = new static();
        $key->booking_id = $booking->id;
        $key->booked_room_id = $bookedRoom->id;
        $key->room_id = $bookedRoom->room_id;
        $key->guest_id = $booking->guest_id ?? 0;
        $key->key_type = $keyType;
        $key->key_value = $keyValue;
        $key->key_hash = hash('sha256', $keyValue);
        $key->valid_from = $booking->check_in ?? now();
        $key->valid_until = $booking->check_out ?? now()->addDay();
        $key->is_active = true;
        $key->save();

        return $key;
    }

    public function isValid(): bool
    {
        return $this->is_active
            && !$this->is_used
            && (!$this->valid_until || $this->valid_until->isFuture());
    }

    /**
     * Persist one access attempt and return the log row. Only a
     * granted attempt bumps usage_count.
     */
    public function recordAccessAttempt(array $context = []): DigitalKeyAccessLog
    {
        $log = new DigitalKeyAccessLog();
        $log->digital_key_id = $this->id;
        $log->booking_id = $this->booking_id;
        $log->room_id = $this->room_id;
        $log->guest_id = $this->guest_id;
        $log->access_method = $context['access_method'] ?? 'unknown';
        $log->device_id = $context['device_id'] ?? null;
        $log->device_type = $context['device_type'] ?? null;
        $log->ip_address = $context['ip_address'] ?? null;
        $log->location = $context['location'] ?? null;
        $log->access_granted = (bool) ($context['access_granted'] ?? false);
        $log->failure_reason = $context['failure_reason'] ?? null;
        $log->save();

        if ($log->access_granted) {
            $this->increment('usage_count');
        }

        return $log;
    }
}