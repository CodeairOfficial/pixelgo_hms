<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DigitalKey extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'room_id',
        'guest_id',
        'key_type',
        'key_value',
        'key_hash',
        'valid_from',
        'valid_until',
        'is_active',
        'is_used',
        'used_at',
        'usage_count',
        'access_logs',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'used_at' => 'datetime',
        'is_active' => 'boolean',
        'is_used' => 'boolean',
        'access_logs' => 'array',
        'metadata' => 'array',
    ];

    /**
     * Get the booking associated with the digital key.
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the room associated with the digital key.
     */
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Get the guest associated with the digital key.
     */
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * Get the access logs for this digital key.
     */
    public function accessLogs()
    {
        return $this->hasMany(DigitalKeyAccessLog::class);
    }

    /**
     * Check if the digital key is currently valid.
     */
    public function isValid(): bool
    {
        if (!$this->is_active || $this->is_used) {
            return false;
        }

        $now = now();
        
        if ($this->valid_from && $now->lt($this->valid_from)) {
            return false;
        }

        if ($this->valid_until && $now->gt($this->valid_until)) {
            return false;
        }

        return true;
    }

    /**
     * Generate a new digital key.
     */
    public static function generateForBooking(Booking $booking, string $keyType = 'qr'): self
    {
        $keyValue = self::generateKeyValue($keyType);
        $keyHash = hash('sha256', $keyValue . $booking->id . time());

        return self::create([
            'booking_id' => $booking->id,
            'room_id' => $booking->room_id,
            'guest_id' => $booking->guest_id,
            'key_type' => $keyType,
            'key_value' => $keyValue,
            'key_hash' => $keyHash,
            'valid_from' => $booking->check_in,
            'valid_until' => $booking->check_out->addHours(2), // 2 hours grace period
            'is_active' => true,
            'metadata' => [
                'generated_at' => now()->toIso8601String(),
                'booking_reference' => $booking->booking_reference,
                'room_number' => $booking->room->room_number ?? null,
            ],
        ]);
    }

    /**
     * Generate key value based on type.
     */
    private static function generateKeyValue(string $type): string
    {
        return match($type) {
            'qr' => 'HK-' . strtoupper(bin2hex(random_bytes(8))),
            'nfc' => 'NFC-' . strtoupper(bin2hex(random_bytes(12))),
            'pin' => str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT),
            'mobile' => 'MOB-' . strtoupper(bin2hex(random_bytes(8))),
            default => 'KEY-' . strtoupper(bin2hex(random_bytes(8))),
        };
    }

    /**
     * Record an access attempt.
     */
    public function recordAccessAttempt(array $data): DigitalKeyAccessLog
    {
        $accessGranted = $this->isValid();
        
        $log = DigitalKeyAccessLog::create([
            'digital_key_id' => $this->id,
            'booking_id' => $this->booking_id,
            'room_id' => $this->room_id,
            'guest_id' => $this->guest_id,
            'access_method' => $data['access_method'] ?? null,
            'device_id' => $data['device_id'] ?? null,
            'device_type' => $data['device_type'] ?? null,
            'ip_address' => $data['ip_address'] ?? request()->ip(),
            'location' => $data['location'] ?? null,
            'access_granted' => $accessGranted,
            'failure_reason' => $accessGranted ? null : ($data['failure_reason'] ?? 'Invalid key'),
            'metadata' => $data['metadata'] ?? [],
        ]);

        if ($accessGranted) {
            $this->increment('usage_count');
            
            if ($this->usage_count >= 1 && !$this->is_used) {
                $this->update(['is_used' => true, 'used_at' => now()]);
            }

            // Update access logs
            $currentLogs = $this->access_logs ?? [];
            $currentLogs[] = [
                'timestamp' => now()->toIso8601String(),
                'access_granted' => true,
                'method' => $data['access_method'] ?? null,
                'device' => $data['device_type'] ?? null,
            ];
            $this->access_logs = $currentLogs;
            $this->save();
        }

        return $log;
    }
}