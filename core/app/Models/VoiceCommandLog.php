<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoiceCommandLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'user_type',
        'command_text',
        'recognized_text',
        'action_taken',
        'success',
        'failure_reason',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'success' => 'boolean',
        'metadata' => 'array',
    ];

    /**
     * Get the user who issued the voice command.
     */
    public function user()
    {
        return $this->morphTo('user');
    }

    /**
     * Scope a query to only include successful commands.
     */
    public function scopeSuccessful($query)
    {
        return $query->where('success', true);
    }

    /**
     * Scope a query to only include failed commands.
     */
    public function scopeFailed($query)
    {
        return $query->where('success', false);
    }

    /**
     * Scope a query to only include commands from a specific user.
     */
    public function scopeForUser($query, $userId, $userType)
    {
        return $query->where('user_id', $userId)
            ->where('user_type', $userType);
    }

    /**
     * Get the user type in a human-readable format.
     */
    public function getUserTypeFormattedAttribute(): string
    {
        return match($this->user_type) {
            'guest' => 'Guest',
            'staff' => 'Staff',
            'admin' => 'Administrator',
            default => ucfirst($this->user_type),
        };
    }

    /**
     * Get the action taken in a human-readable format.
     */
    public function getActionTakenFormattedAttribute(): string
    {
        if (empty($this->action_taken)) {
            return 'No action taken';
        }

        return match($this->action_taken) {
            'room_service_request' => 'Room Service Request',
            'housekeeping_request' => 'Housekeeping Request',
            'temperature_adjust' => 'Temperature Adjustment',
            'lights_control' => 'Lights Control',
            'tv_control' => 'TV Control',
            'curtains_control' => 'Curtains Control',
            'wakeup_call' => 'Wake-up Call',
            'food_order' => 'Food Order',
            'information_request' => 'Information Request',
            'emergency_assistance' => 'Emergency Assistance',
            default => ucfirst(str_replace('_', ' ', $this->action_taken)),
        };
    }

    /**
     * Get the failure reason in a human-readable format.
     */
    public function getFailureReasonFormattedAttribute(): string
    {
        if ($this->success) {
            return 'Command successful';
        }

        return match($this->failure_reason) {
            'speech_not_recognized' => 'Speech not recognized',
            'command_not_understood' => 'Command not understood',
            'invalid_command' => 'Invalid command',
            'permission_denied' => 'Permission denied',
            'system_error' => 'System error',
            'network_error' => 'Network error',
            'device_not_supported' => 'Device not supported',
            default => $this->failure_reason ?? 'Unknown error',
        };
    }

    /**
     * Record a voice command attempt.
     */
    public static function recordAttempt(array $data): self
    {
        return self::create([
            'user_id' => $data['user_id'] ?? null,
            'user_type' => $data['user_type'] ?? null,
            'command_text' => $data['command_text'] ?? '',
            'recognized_text' => $data['recognized_text'] ?? '',
            'action_taken' => $data['action_taken'] ?? null,
            'success' => $data['success'] ?? false,
            'failure_reason' => $data['failure_reason'] ?? null,
            'metadata' => array_merge($data['metadata'] ?? [], [
                'device_info' => $data['device_info'] ?? null,
                'language' => $data['language'] ?? 'en',
                'confidence_score' => $data['confidence_score'] ?? null,
                'processing_time_ms' => $data['processing_time_ms'] ?? null,
            ]),
        ]);
    }

    /**
     * Get common voice commands for suggestions.
     */
    public static function getCommonCommands(string $userType = 'guest'): array
    {
        $commonCommands = [
            'guest' => [
                'Turn on the lights',
                'Turn off the lights',
                'Adjust temperature to [number] degrees',
                'Call room service',
                'Request housekeeping',
                'Order breakfast',
                'Set wake-up call for [time]',
                'Open the curtains',
                'Close the curtains',
                'Turn on the TV',
                'Change TV channel to [number]',
                'Request extra towels',
                'Call front desk',
                'What time is checkout?',
                'Where is the gym?',
                'Order room service menu',
                'Request late checkout',
                'Emergency assistance',
            ],
            'staff' => [
                'Check room status',
                'Mark room as clean',
                'Report maintenance issue',
                'Check guest information',
                'Create new booking',
                'Process check-in',
                'Process check-out',
                'Generate report',
                'Check inventory',
                'Send message to guest',
                'Update room availability',
                'Check payment status',
                'View today\'s arrivals',
                'View today\'s departures',
                'Check restaurant reservations',
                'Update housekeeping schedule',
            ],
        ];

        return $commonCommands[$userType] ?? $commonCommands['guest'];
    }

    /**
     * Analyze command success rate for a user.
     */
    public static function getSuccessRate($userId, $userType): array
    {
        $total = self::forUser($userId, $userType)->count();
        $successful = self::forUser($userId, $userType)->successful()->count();

        if ($total === 0) {
            return [
                'total' => 0,
                'successful' => 0,
                'failed' => 0,
                'success_rate' => 0,
            ];
        }

        return [
            'total' => $total,
            'successful' => $successful,
            'failed' => $total - $successful,
            'success_rate' => round(($successful / $total) * 100, 2),
        ];
    }
}