<?php

namespace App\Services;

use App\Models\VoiceCommandLog;
use App\Models\Guest;
use App\Models\Staff;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class VoiceCommandService
{
    /**
     * Process a voice command.
     */
    public function processCommand(array $data): array
    {
        $commandText = $data['command_text'] ?? '';
        $recognizedText = $data['recognized_text'] ?? $commandText;
        $userId = $data['user_id'] ?? null;
        $userType = $data['user_type'] ?? null;
        
        // Log the command attempt
        $logData = [
            'user_id' => $userId,
            'user_type' => $userType,
            'command_text' => $commandText,
            'recognized_text' => $recognizedText,
            'metadata' => $data['metadata'] ?? [],
        ];

        try {
            // Parse and understand the command
            $parsedCommand = $this->parseCommand($recognizedText, $userType);
            
            if (!$parsedCommand['valid']) {
                $logData['success'] = false;
                $logData['failure_reason'] = $parsedCommand['failure_reason'];
                $logData['action_taken'] = null;
                
                $log = VoiceCommandLog::recordAttempt($logData);
                
                return [
                    'success' => false,
                    'message' => $parsedCommand['message'],
                    'failure_reason' => $parsedCommand['failure_reason'],
                    'log_id' => $log->id,
                    'suggestions' => $this->getCommandSuggestions($userType),
                ];
            }

            // Execute the command
            $result = $this->executeCommand($parsedCommand, $userId, $userType, $data);
            
            $logData['success'] = $result['success'];
            $logData['action_taken'] = $parsedCommand['action'];
            $logData['failure_reason'] = $result['success'] ? null : ($result['failure_reason'] ?? 'command_execution_failed');
            
            $log = VoiceCommandLog::recordAttempt($logData);
            
            return array_merge($result, [
                'log_id' => $log->id,
                'parsed_command' => $parsedCommand,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Voice command processing failed', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            
            $logData['success'] = false;
            $logData['failure_reason'] = 'system_error';
            $logData['action_taken'] = null;
            
            $log = VoiceCommandLog::recordAttempt($logData);
            
            return [
                'success' => false,
                'message' => 'System error occurred while processing command',
                'failure_reason' => 'system_error',
                'log_id' => $log->id,
            ];
        }
    }

    /**
     * Parse and understand the voice command.
     */
    private function parseCommand(string $text, ?string $userType = 'guest'): array
    {
        $text = strtolower(trim($text));
        
        // Common command patterns
        $patterns = $this->getCommandPatterns($userType);
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern['regex'], $text, $matches)) {
                return [
                    'valid' => true,
                    'action' => $pattern['action'],
                    'parameters' => $this->extractParameters($matches, $pattern),
                    'confidence' => $this->calculateConfidence($text, $pattern['keywords']),
                    'original_text' => $text,
                ];
            }
        }
        
        // Check for similar commands using keyword matching
        $bestMatch = $this->findBestKeywordMatch($text, $userType);
        
        if ($bestMatch) {
            return [
                'valid' => true,
                'action' => $bestMatch['action'],
                'parameters' => [],
                'confidence' => $bestMatch['confidence'],
                'original_text' => $text,
                'note' => 'Command matched by keyword similarity',
            ];
        }
        
        return [
            'valid' => false,
            'failure_reason' => 'command_not_understood',
            'message' => 'Sorry, I didn\'t understand that command. Please try again.',
        ];
    }

    /**
     * Get command patterns based on user type.
     */
    private function getCommandPatterns(string $userType): array
    {
        $patterns = [
            // Room control commands
            [
                'action' => 'lights_control',
                'keywords' => ['light', 'lights', 'turn on', 'turn off', 'switch'],
                'regex' => '/\b(turn\s+(on|off)|switch)\s+(the\s+)?lights?\b/i',
            ],
            [
                'action' => 'temperature_adjust',
                'keywords' => ['temperature', 'temp', 'degrees', 'celsius', 'fahrenheit', 'hot', 'cold'],
                'regex' => '/\b(set|adjust|change)\s+(the\s+)?temperature\s+(to\s+)?(\d+)\s*(degrees?|°)?\b/i',
            ],
            [
                'action' => 'curtains_control',
                'keywords' => ['curtain', 'curtains', 'open', 'close', 'blinds'],
                'regex' => '/\b(open|close)\s+(the\s+)?(curtains?|blinds?)\b/i',
            ],
            [
                'action' => 'tv_control',
                'keywords' => ['tv', 'television', 'channel', 'turn on', 'turn off'],
                'regex' => '/\b(turn\s+(on|off)|change\s+channel|switch\s+channel)\s+(the\s+)?tv\b/i',
            ],
            
            // Service requests
            [
                'action' => 'room_service_request',
                'keywords' => ['room service', 'food', 'order', 'menu', 'breakfast', 'lunch', 'dinner'],
                'regex' => '/\b(call|request|order)\s+(room\s+)?service\b/i',
            ],
            [
                'action' => 'housekeeping_request',
                'keywords' => ['housekeeping', 'clean', 'cleaning', 'towel', 'toiletries'],
                'regex' => '/\b(request|call)\s+housekeeping\b/i',
            ],
            [
                'action' => 'wakeup_call',
                'keywords' => ['wake up', 'wakeup', 'alarm', 'morning call'],
                'regex' => '/\b(set|schedule)\s+(a\s+)?wake\s*up\s+call\s+(for\s+)?(\d{1,2}(?::\d{2})?\s*(?:am|pm)?)\b/i',
            ],
            
            // Information requests
            [
                'action' => 'information_request',
                'keywords' => ['what time', 'when', 'where is', 'how to', 'information'],
                'regex' => '/\b(what\s+time\s+is\s+checkout|where(\'s|\s+is)\s+the\s+(gym|pool|restaurant)|how\s+do\s+I)\b/i',
            ],
            
            // Emergency
            [
                'action' => 'emergency_assistance',
                'keywords' => ['emergency', 'help', 'urgent', 'assistance', 'security'],
                'regex' => '/\b(emergency|help|urgent\s+assistance)\b/i',
            ],
        ];

        // Add staff-specific patterns
        if ($userType === 'staff') {
            $patterns = array_merge($patterns, [
                [
                    'action' => 'check_room_status',
                    'keywords' => ['room status', 'check room', 'room available'],
                    'regex' => '/\b(check|what(\'s|\s+is))\s+(the\s+)?(room\s+)?status\b/i',
                ],
                [
                    'action' => 'mark_room_clean',
                    'keywords' => ['mark clean', 'room cleaned', 'cleaning done'],
                    'regex' => '/\b(mark\s+room\s+(\d+)\s+as\s+clean|room\s+(\d+)\s+cleaned)\b/i',
                ],
                [
                    'action' => 'create_booking',
                    'keywords' => ['create booking', 'new booking', 'book room'],
                    'regex' => '/\b(create|make)\s+(a\s+)?(new\s+)?booking\b/i',
                ],
            ]);
        }

        return $patterns;
    }

    /**
     * Extract parameters from command matches.
     */
    private function extractParameters(array $matches, array $pattern): array
    {
        $parameters = [];
        
        switch ($pattern['action']) {
            case 'temperature_adjust':
                if (isset($matches[4])) {
                    $parameters['temperature'] = (int) $matches[4];
                    $parameters['unit'] = 'celsius'; // Default
                }
                break;
                
            case 'wakeup_call':
                if (isset($matches[4])) {
                    $parameters['time'] = $matches[4];
                }
                break;
                
            case 'mark_room_clean':
                if (isset($matches[2])) {
                    $parameters['room_number'] = $matches[2];
                } elseif (isset($matches[3])) {
                    $parameters['room_number'] = $matches[3];
                }
                break;
        }
        
        return $parameters;
    }

    /**
     * Calculate confidence score for command recognition.
     */
    private function calculateConfidence(string $text, array $keywords): float
    {
        $text = strtolower($text);
        $matches = 0;
        
        foreach ($keywords as $keyword) {
            if (str_contains($text, strtolower($keyword))) {
                $matches++;
            }
        }
        
        $totalKeywords = count($keywords);
        if ($totalKeywords === 0) {
            return 0.0;
        }
        
        return min(1.0, $matches / $totalKeywords);
    }

    /**
     * Find best keyword match for unrecognized command.
     */
    private function findBestKeywordMatch(string $text, ?string $userType): ?array
    {
        $text = strtolower($text);
        $patterns = $this->getCommandPatterns($userType);
        $bestMatch = null;
        $bestScore = 0.0;
        
        foreach ($patterns as $pattern) {
            $score = $this->calculateConfidence($text, $pattern['keywords']);
            
            if ($score > $bestScore && $score > 0.3) { // Threshold for keyword matching
                $bestScore = $score;
                $bestMatch = $pattern;
                $bestMatch['confidence'] = $score;
            }
        }
        
        return $bestMatch;
    }

    /**
     * Execute the parsed command.
     */
    private function executeCommand(array $parsedCommand, $userId, $userType, array $context): array
    {
        $action = $parsedCommand['action'];
        $parameters = $parsedCommand['parameters'];
        
        switch ($action) {
            case 'lights_control':
                return $this->executeLightsControl($userId, $userType, $parameters, $context);
                
            case 'temperature_adjust':
                return $this->executeTemperatureAdjust($userId, $userType, $parameters, $context);
                
            case 'curtains_control':
                return $this->executeCurtainsControl($userId, $userType, $parameters, $context);
                
            case 'tv_control':
                return $this->executeTvControl($userId, $userType, $parameters, $context);
                
            case 'room_service_request':
                return $this->executeRoomServiceRequest($userId, $userType, $parameters, $context);
                
            case 'housekeeping_request':
                return $this->executeHousekeepingRequest($userId, $userType, $parameters, $context);
                
            case 'wakeup_call':
                return $this->executeWakeupCall($userId, $userType, $parameters, $context);
                
            case 'information_request':
                return $this->executeInformationRequest($userId, $userType, $parameters, $context);
                
            case 'emergency_assistance':
                return $this->executeEmergencyAssistance($userId, $userType, $parameters, $context);
                
            case 'check_room_status':
                return $this->executeCheckRoomStatus($userId, $userType, $parameters, $context);
                
            case 'mark_room_clean':
                return $this->executeMarkRoomClean($userId, $userType, $parameters, $context);
                
            case 'create_booking':
                return $this->executeCreateBooking($userId, $userType, $parameters, $context);
                
            default:
                $friendlyAction = str_replace('_', ' ', $action);
                return [
                    'success' => false,
                    'message' => "I understood your request for '{$friendlyAction}', but that specific feature is not available at the moment. How else can I help you?",
                    'failure_reason' => 'action_not_supported',
                    'action' => $action,
                    'suggestions' => $this->getCommandSuggestions($userType),
                ];
        }
    }

    /**
     * Execute lights control command.
     */
    private function executeLightsControl($userId, $userType, array $parameters, array $context): array
    {
        $commandText = $context['recognized_text'] ?? '';
        $isTurnOn = stripos($commandText, 'turn on') !== false || stripos($commandText, 'switch on') !== false;
        
        $guest = $userType === 'guest' ? Guest::find($userId) : null;
        $roomNumber = $this->getGuestRoomNumber($guest);
        
        if ($roomNumber) {
            $room = Room::where('room_number', $roomNumber)->first();
            if ($room) {
                $devices = \App\Models\IotDevice::where('room_id', $room->id)
                    ->where('type', 'lights')
                    ->get();
                    
                foreach ($devices as $device) {
                    $device->status = $isTurnOn ? 'on' : 'off';
                    $device->save();
                }
            }
        }
        
        return [
            'success' => true,
            'message' => $isTurnOn ? 'Lights turned on successfully' : 'Lights turned off successfully',
            'action' => 'lights_control',
            'parameters' => [
                'state' => $isTurnOn ? 'on' : 'off',
            ],
            'device_response' => [
                'status' => 'success',
                'action' => $isTurnOn ? 'lights_on' : 'lights_off',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute temperature adjust command.
     */
    private function executeTemperatureAdjust($userId, $userType, array $parameters, array $context): array
    {
        $temperature = $parameters['temperature'] ?? 22; // Default to 22°C
        $unit = $parameters['unit'] ?? 'celsius';
        
        $guest = $userType === 'guest' ? Guest::find($userId) : null;
        $roomNumber = $this->getGuestRoomNumber($guest);
        
        if ($roomNumber) {
            $room = Room::where('room_number', $roomNumber)->first();
            if ($room) {
                $device = \App\Models\IotDevice::where('room_id', $room->id)
                    ->where('type', 'temperature')
                    ->first();
                    
                if ($device) {
                    $device->status = $temperature;
                    $settings = $device->settings ?? [];
                    $settings['unit'] = $unit;
                    $device->settings = $settings;
                    $device->save();
                }
            }
        }
        
        return [
            'success' => true,
            'message' => "Temperature set to {$temperature}°{$unit}",
            'action' => 'temperature_adjust',
            'parameters' => $parameters,
            'device_response' => [
                'status' => 'success',
                'target_temperature' => $temperature,
                'unit' => $unit,
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute curtains control command.
     */
    private function executeCurtainsControl($userId, $userType, array $parameters, array $context): array
    {
        $commandText = $context['recognized_text'] ?? '';
        $isOpen = stripos($commandText, 'open') !== false;
        
        $guest = $userType === 'guest' ? Guest::find($userId) : null;
        $roomNumber = $this->getGuestRoomNumber($guest);
        
        if ($roomNumber) {
            $room = Room::where('room_number', $roomNumber)->first();
            if ($room) {
                $devices = \App\Models\IotDevice::where('room_id', $room->id)
                    ->where('type', 'curtains')
                    ->get();
                    
                foreach ($devices as $device) {
                    $device->status = $isOpen ? 'open' : 'closed';
                    $device->save();
                }
            }
        }
        
        return [
            'success' => true,
            'message' => $isOpen ? 'Curtains opened successfully' : 'Curtains closed successfully',
            'action' => 'curtains_control',
            'parameters' => [
                'state' => $isOpen ? 'open' : 'closed',
            ],
            'device_response' => [
                'status' => 'success',
                'action' => $isOpen ? 'curtains_open' : 'curtains_closed',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute TV control command.
     */
    private function executeTvControl($userId, $userType, array $parameters, array $context): array
    {
        $commandText = $context['recognized_text'] ?? '';
        $isTurnOn = stripos($commandText, 'turn on') !== false || stripos($commandText, 'switch on') !== false;
        
        $guest = $userType === 'guest' ? Guest::find($userId) : null;
        $roomNumber = $this->getGuestRoomNumber($guest);
        
        if ($roomNumber) {
            $room = Room::where('room_number', $roomNumber)->first();
            if ($room) {
                $devices = \App\Models\IotDevice::where('room_id', $room->id)
                    ->where('type', 'tv')
                    ->get();
                    
                foreach ($devices as $device) {
                    $device->status = $isTurnOn ? 'on' : 'off';
                    $device->save();
                }
            }
        }
        
        return [
            'success' => true,
            'message' => $isTurnOn ? 'TV turned on successfully' : 'TV turned off successfully',
            'action' => 'tv_control',
            'parameters' => [
                'state' => $isTurnOn ? 'on' : 'off',
            ],
            'device_response' => [
                'status' => 'success',
                'action' => $isTurnOn ? 'tv_on' : 'tv_off',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }
    private function executeRoomServiceRequest($userId, $userType, array $parameters, array $context): array
    {
        // Get guest information
        $guest = null;
        if ($userType === 'guest') {
            $guest = Guest::find($userId);
        }
        
        $roomNumber = $this->getGuestRoomNumber($guest);
        
        if ($roomNumber) {
            $room = Room::with('hotel')->where('room_number', $roomNumber)->first();
            $booking = Booking::where('guest_id', $guest->id)
                ->where('check_in', '<=', now())
                ->where('check_out', '>=', now())
                ->first();

            if ($room) {
                $order = new \App\Models\Restaurant\RestaurantOrder();
                if (\Illuminate\Support\Facades\Schema::hasColumn('restaurant_orders', 'owner_id')) {
                    $order->owner_id = $room->hotel?->owner_id;
                }
                $order->vendor_id = $room->hotel?->owner_id ?? 1;
                if (\Illuminate\Support\Facades\Schema::hasColumn('restaurant_orders', 'hotel_id')) {
                    $order->hotel_id = $room->hotel_id;
                }
                $order->mode = 'room_delivery';
                $order->status = 'open';
                if ($booking) {
                    $order->booking_id = $booking->id;
                    $order->charge_to_room = true;
                }
                $order->room_no_snapshot = $roomNumber;
                if ($guest) {
                    $order->guest_id = $guest->id;
                    $order->guest_name_snapshot = $guest->name;
                }
                $order->subtotal = 0;
                $order->grand_total = 0;
                $order->paid_amount = 0;
                $order->save();
            }
        }
        
        return [
            'success' => true,
            'message' => 'Room service has been notified. They will contact you shortly.',
            'action' => 'room_service_request',
            'parameters' => $parameters,
            'notification' => [
                'type' => 'room_service_request',
                'guest_id' => $guest?->id,
                'guest_name' => $guest?->name,
                'room_number' => $roomNumber,
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute housekeeping request command.
     */
    private function executeHousekeepingRequest($userId, $userType, array $parameters, array $context): array
    {
        // Get guest information
        $guest = null;
        if ($userType === 'guest') {
            $guest = Guest::find($userId);
        }
        
        $roomNumber = $this->getGuestRoomNumber($guest);
        
        if ($roomNumber) {
            $room = Room::with('hotel')->where('room_number', $roomNumber)->first();
            if ($room) {
                \App\Models\HousekeepingTask::create([
                    'owner_id' => $room->hotel?->owner_id ?? 1,
                    'hotel_id' => $room->hotel_id,
                    'room_id' => $room->id,
                    'floor' => $room->floor ?? '1',
                    'type' => 'cleaning',
                    'title' => 'Requested by Voice Command',
                    'instructions' => 'Guest requested housekeeping via voice command.',
                    'priority' => 'high',
                    'status' => 'pending',
                    'scheduled_for' => now(),
                    'created_by' => 'system',
                ]);
            }
        }
        
        return [
            'success' => true,
            'message' => 'Housekeeping has been notified. They will attend to your request shortly.',
            'action' => 'housekeeping_request',
            'parameters' => $parameters,
            'notification' => [
                'type' => 'housekeeping_request',
                'guest_id' => $guest?->id,
                'guest_name' => $guest?->name,
                'room_number' => $roomNumber,
                'priority' => 'normal',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute wake-up call command.
     */
    private function executeWakeupCall($userId, $userType, array $parameters, array $context): array
    {
        $time = $parameters['time'] ?? '07:00';
        
        // Validate time format
        if (!preg_match('/^\d{1,2}(?::\d{2})?\s*(?:am|pm)?$/i', $time)) {
            return [
                'success' => false,
                'message' => 'Please specify a valid time for the wake-up call',
                'failure_reason' => 'invalid_time_format',
            ];
        }
        
        // Get guest information
        $guest = null;
        if ($userType === 'guest') {
            $guest = Guest::find($userId);
        }
        
        $roomNumber = $this->getGuestRoomNumber($guest);
        
        if ($roomNumber) {
            $room = Room::where('room_number', $roomNumber)->first();
            if ($room) {
                \App\Models\SystemAlert::createAlert([
                    'type' => 'wakeup_call',
                    'severity' => 'INFO',
                    'title' => "Wake-up call for Room {$roomNumber}",
                    'message' => "Guest requested a wake-up call at {$time}.",
                    'category' => 'front_desk',
                    'metadata' => [
                        'room_number' => $roomNumber,
                        'guest_name' => $guest?->name,
                        'time' => $time,
                    ]
                ]);
            }
        }
        
        return [
            'success' => true,
            'message' => "Wake-up call scheduled for {$time}",
            'action' => 'wakeup_call',
            'parameters' => $parameters,
            'notification' => [
                'type' => 'wakeup_call_scheduled',
                'guest_id' => $guest?->id,
                'guest_name' => $guest?->name,
                'room_number' => $roomNumber,
                'scheduled_time' => $time,
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute information request command.
     */
    private function executeInformationRequest($userId, $userType, array $parameters, array $context): array
    {
        $commandText = $context['recognized_text'] ?? '';
        $commandText = strtolower($commandText);
        
        $response = '';
        
        if (str_contains($commandText, 'checkout')) {
            $response = 'Checkout time is 12:00 PM. Late checkout may be available upon request.';
        } elseif (str_contains($commandText, 'gym')) {
            $response = 'The gym is located on the 3rd floor and is open from 6:00 AM to 10:00 PM daily.';
        } elseif (str_contains($commandText, 'pool')) {
            $response = 'The swimming pool is located on the rooftop and is open from 7:00 AM to 9:00 PM.';
        } elseif (str_contains($commandText, 'restaurant')) {
            $response = 'Our restaurant is on the ground floor, open from 7:00 AM to 11:00 PM. Breakfast is served from 7-10 AM, lunch from 12-3 PM, and dinner from 6-10 PM.';
        } else {
            $response = 'For more information, please visit the front desk or check the hotel directory in your room.';
        }
        
        return [
            'success' => true,
            'message' => $response,
            'action' => 'information_request',
            'parameters' => $parameters,
        ];
    }

    /**
     * Execute emergency assistance command.
     */
    private function executeEmergencyAssistance($userId, $userType, array $parameters, array $context): array
    {
        // Get guest information
        $guest = null;
        if ($userType === 'guest') {
            $guest = Guest::find($userId);
        }
        
        $roomNumber = $this->getGuestRoomNumber($guest);
        
        if ($roomNumber) {
            $room = Room::where('room_number', $roomNumber)->first();
            if ($room) {
                \App\Models\SystemAlert::createAlert([
                    'type' => 'emergency',
                    'severity' => 'CRITICAL',
                    'title' => "Emergency Assistance Requested - Room {$roomNumber}",
                    'message' => "Guest requested emergency assistance via voice command.",
                    'category' => 'security',
                    'metadata' => [
                        'room_number' => $roomNumber,
                        'guest_name' => $guest?->name,
                    ]
                ]);
            }
        }
        
        return [
            'success' => true,
            'message' => 'Emergency assistance has been alerted. Security and medical staff are on their way.',
            'action' => 'emergency_assistance',
            'parameters' => $parameters,
            'emergency_alert' => [
                'type' => 'emergency_assistance',
                'guest_id' => $guest?->id,
                'guest_name' => $guest?->name,
                'room_number' => $roomNumber,
                'priority' => 'high',
                'timestamp' => now()->toIso8601String(),
                'responders_notified' => ['security', 'medical', 'front_desk'],
            ],
        ];
    }

    /**
     * Execute check room status command (staff only).
     */
    private function executeCheckRoomStatus($userId, $userType, array $parameters, array $context): array
    {
        if ($userType !== 'staff') {
            return [
                'success' => false,
                'message' => 'This command is only available to staff members',
                'failure_reason' => 'permission_denied',
            ];
        }
        
        // In a real implementation, this would fetch room status from database
        // For now, we'll simulate the action
        
        return [
            'success' => true,
            'message' => 'Room status report generated',
            'action' => 'check_room_status',
            'parameters' => $parameters,
            'report' => [
                'total_rooms' => 150,
                'occupied' => 120,
                'vacant' => 25,
                'maintenance' => 5,
                'occupancy_rate' => '80%',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Get guest room number.
     */
    private function getGuestRoomNumber(?Guest $guest): ?string
    {
        if (!$guest) {
            return null;
        }
        
        // Get active booking for guest
        $booking = Booking::where('guest_id', $guest->id)
            ->where('check_in', '<=', now())
            ->where('check_out', '>=', now())
            ->with('room')
            ->first();
            
        return $booking?->room?->room_number;
    }

    /**
     * Get command suggestions for a user type.
     */
    public function getCommandSuggestions(?string $userType = 'guest'): array
    {
        return VoiceCommandLog::getCommonCommands($userType);
    }

    /**
     * Get voice command statistics.
     */
    public function getStatistics($hotelId = null): array
    {
        $cacheKey = "voice_command_statistics" . ($hotelId ? "_{$hotelId}" : '');
        
        return Cache::remember($cacheKey, 600, function () use ($hotelId) {
            $query = VoiceCommandLog::query();
            
            if ($hotelId) {
                // Filter by hotel if applicable
                // This would need to be adjusted based on your data structure
            }

            $totalCommands = $query->count();
            $successfulCommands = $query->clone()->where('success', true)->count();
            $failedCommands = $totalCommands - $successfulCommands;
            
            // Commands by user type
            $byUserType = $query->clone()
                ->selectRaw('user_type, COUNT(*) as count')
                ->groupBy('user_type')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->user_type => $item->count];
                })
                ->toArray();

            // Most common actions
            $commonActions = $query->clone()
                ->selectRaw('action_taken, COUNT(*) as count')
                ->whereNotNull('action_taken')
                ->groupBy('action_taken')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    return [
                        'action' => $item->action_taken,
                        'action_formatted' => (new VoiceCommandLog())->getActionTakenFormattedAttribute(),
                        'count' => $item->count,
                    ];
                })
                ->toArray();

            // Success rate over time (last 7 days)
            $successRateData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $dayQuery = VoiceCommandLog::whereDate('created_at', $date);
                
                if ($hotelId) {
                    // Filter by hotel
                }
                
                $dayTotal = $dayQuery->count();
                $daySuccessful = $dayQuery->clone()->where('success', true)->count();
                
                $successRateData[] = [
                    'date' => $date,
                    'total' => $dayTotal,
                    'successful' => $daySuccessful,
                    'success_rate' => $dayTotal > 0 ? round(($daySuccessful / $dayTotal) * 100, 2) : 0,
                ];
            }

            return [
                'total_commands' => $totalCommands,
                'successful_commands' => $successfulCommands,
                'failed_commands' => $failedCommands,
                'success_rate' => $totalCommands > 0 ? round(($successfulCommands / $totalCommands) * 100, 2) : 0,
                'by_user_type' => $byUserType,
                'common_actions' => $commonActions,
                'success_rate_trend' => $successRateData,
                'top_users' => $this->getTopUsers($hotelId),
            ];
        });
    }

    /**
     * Get top users by command usage.
     */
    private function getTopUsers(?int $hotelId, int $limit = 10): array
    {
        $query = VoiceCommandLog::selectRaw('user_id, user_type, COUNT(*) as command_count, SUM(CASE WHEN success = 1 THEN 1 ELSE 0 END) as success_count')
            ->whereNotNull('user_id')
            ->groupBy('user_id', 'user_type')
            ->orderBy('command_count', 'desc')
            ->limit($limit);
            
        if ($hotelId) {
            // Filter by hotel if applicable
        }

        return $query->get()
            ->map(function ($item) {
                return [
                    'user_id' => $item->user_id,
                    'user_type' => $item->user_type,
                    'user_type_formatted' => (new VoiceCommandLog())->getUserTypeFormattedAttribute(),
                    'command_count' => $item->command_count,
                    'success_count' => $item->success_count,
                    'success_rate' => $item->command_count > 0 ? round(($item->success_count / $item->command_count) * 100, 2) : 0,
                ];
            })
            ->toArray();
    }

    // Other execute methods would be implemented similarly
    private function executeCurtainsControl_dup1($userId, $userType, array $parameters, array $context): array
    {
        return [
            'success' => true,
            'message' => 'Curtains control command executed',
            'action' => 'curtains_control',
            'parameters' => $parameters,
        ];
    }

    private function executeTvControl_dup1($userId, $userType, array $parameters, array $context): array
    {
        return [
            'success' => true,
            'message' => 'TV control command executed',
            'action' => 'tv_control',
            'parameters' => $parameters,
        ];
    }

    private function executeMarkRoomClean_dup1($userId, $userType, array $parameters, array $context): array
    {
        return [
            'success' => true,
            'message' => 'Room marked as clean',
            'action' => 'mark_room_clean',
            'parameters' => $parameters,
        ];
    }

    private function executeCreateBooking($userId, $userType, array $parameters, array $context): array
    {
        return [
            'success' => true,
            'message' => 'Booking creation initiated',
            'action' => 'create_booking',
            'parameters' => $parameters,
        ];
    }
}

namespace App\Services;

use App\Models\VoiceCommandLog;
use App\Models\Guest;
use App\Models\Staff;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class VoiceCommandService_dup
{
    /**
     * Process a voice command.
     */
    public function processCommand(array $data): array
    {
        $commandText = $data['command_text'] ?? '';
        $recognizedText = $data['recognized_text'] ?? $commandText;
        $userId = $data['user_id'] ?? null;
        $userType = $data['user_type'] ?? null;
        
        // Log the command attempt
        $logData = [
            'user_id' => $userId,
            'user_type' => $userType,
            'command_text' => $commandText,
            'recognized_text' => $recognizedText,
            'metadata' => $data['metadata'] ?? [],
        ];

        try {
            // Parse and understand the command
            $parsedCommand = $this->parseCommand($recognizedText, $userType);
            
            if (!$parsedCommand['valid']) {
                $logData['success'] = false;
                $logData['failure_reason'] = $parsedCommand['failure_reason'];
                $logData['action_taken'] = null;
                
                $log = VoiceCommandLog::recordAttempt($logData);
                
                return [
                    'success' => false,
                    'message' => $parsedCommand['message'],
                    'failure_reason' => $parsedCommand['failure_reason'],
                    'log_id' => $log->id,
                    'suggestions' => $this->getCommandSuggestions($userType),
                ];
            }

            // Execute the command
            $result = $this->executeCommand($parsedCommand, $userId, $userType, $data);
            
            $logData['success'] = $result['success'];
            $logData['action_taken'] = $parsedCommand['action'];
            $logData['failure_reason'] = $result['success'] ? null : ($result['failure_reason'] ?? 'command_execution_failed');
            
            $log = VoiceCommandLog::recordAttempt($logData);
            
            return array_merge($result, [
                'log_id' => $log->id,
                'parsed_command' => $parsedCommand,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Voice command processing failed', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            
            $logData['success'] = false;
            $logData['failure_reason'] = 'system_error';
            $logData['action_taken'] = null;
            
            $log = VoiceCommandLog::recordAttempt($logData);
            
            return [
                'success' => false,
                'message' => 'System error occurred while processing command',
                'failure_reason' => 'system_error',
                'log_id' => $log->id,
            ];
        }
    }

    /**
     * Parse and understand the voice command.
     */
    private function parseCommand(string $text, ?string $userType = 'guest'): array
    {
        $text = strtolower(trim($text));
        
        // Common command patterns
        $patterns = $this->getCommandPatterns($userType);
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern['regex'], $text, $matches)) {
                return [
                    'valid' => true,
                    'action' => $pattern['action'],
                    'parameters' => $this->extractParameters($matches, $pattern),
                    'confidence' => $this->calculateConfidence($text, $pattern['keywords']),
                    'original_text' => $text,
                ];
            }
        }
        
        // Check for similar commands using keyword matching
        $bestMatch = $this->findBestKeywordMatch($text, $userType);
        
        if ($bestMatch) {
            return [
                'valid' => true,
                'action' => $bestMatch['action'],
                'parameters' => [],
                'confidence' => $bestMatch['confidence'],
                'original_text' => $text,
                'note' => 'Command matched by keyword similarity',
            ];
        }
        
        return [
            'valid' => false,
            'failure_reason' => 'command_not_understood',
            'message' => 'Sorry, I didn\'t understand that command. Please try again.',
        ];
    }

    /**
     * Get command patterns based on user type.
     */
    private function getCommandPatterns(string $userType): array
    {
        $patterns = [
            // Room control commands
            [
                'action' => 'lights_control',
                'keywords' => ['light', 'lights', 'turn on', 'turn off', 'switch'],
                'regex' => '/\b(turn\s+(on|off)|switch)\s+(the\s+)?lights?\b/i',
            ],
            [
                'action' => 'temperature_adjust',
                'keywords' => ['temperature', 'temp', 'degrees', 'celsius', 'fahrenheit', 'hot', 'cold'],
                'regex' => '/\b(set|adjust|change)\s+(the\s+)?temperature\s+(to\s+)?(\d+)\s*(degrees?|°)?\b/i',
            ],
            [
                'action' => 'curtains_control',
                'keywords' => ['curtain', 'curtains', 'open', 'close', 'blinds'],
                'regex' => '/\b(open|close)\s+(the\s+)?(curtains?|blinds?)\b/i',
            ],
            [
                'action' => 'tv_control',
                'keywords' => ['tv', 'television', 'channel', 'turn on', 'turn off'],
                'regex' => '/\b(turn\s+(on|off)|change\s+channel|switch\s+channel)\s+(the\s+)?tv\b/i',
            ],
            
            // Service requests
            [
                'action' => 'room_service_request',
                'keywords' => ['room service', 'food', 'order', 'menu', 'breakfast', 'lunch', 'dinner'],
                'regex' => '/\b(call|request|order)\s+(room\s+)?service\b/i',
            ],
            [
                'action' => 'housekeeping_request',
                'keywords' => ['housekeeping', 'clean', 'cleaning', 'towel', 'toiletries'],
                'regex' => '/\b(request|call)\s+housekeeping\b/i',
            ],
            [
                'action' => 'wakeup_call',
                'keywords' => ['wake up', 'wakeup', 'alarm', 'morning call'],
                'regex' => '/\b(set|schedule)\s+(a\s+)?wake\s*up\s+call\s+(for\s+)?(\d{1,2}(?::\d{2})?\s*(?:am|pm)?)\b/i',
            ],
            
            // Information requests
            [
                'action' => 'information_request',
                'keywords' => ['what time', 'when', 'where is', 'how to', 'information'],
                'regex' => '/\b(what\s+time\s+is\s+checkout|where(\'s|\s+is)\s+the\s+(gym|pool|restaurant)|how\s+do\s+I)\b/i',
            ],
            
            // Emergency
            [
                'action' => 'emergency_assistance',
                'keywords' => ['emergency', 'help', 'urgent', 'assistance', 'security'],
                'regex' => '/\b(emergency|help|urgent\s+assistance)\b/i',
            ],
        ];

        // Add staff-specific patterns
        if ($userType === 'staff') {
            $patterns = array_merge($patterns, [
                [
                    'action' => 'check_room_status',
                    'keywords' => ['room status', 'check room', 'room available'],
                    'regex' => '/\b(check|what(\'s|\s+is))\s+(the\s+)?(room\s+)?status\b/i',
                ],
                [
                    'action' => 'mark_room_clean',
                    'keywords' => ['mark clean', 'room cleaned', 'cleaning done'],
                    'regex' => '/\b(mark\s+room\s+(\d+)\s+as\s+clean|room\s+(\d+)\s+cleaned)\b/i',
                ],
                [
                    'action' => 'create_booking',
                    'keywords' => ['create booking', 'new booking', 'book room'],
                    'regex' => '/\b(create|make)\s+(a\s+)?(new\s+)?booking\b/i',
                ],
            ]);
        }

        return $patterns;
    }

    /**
     * Extract parameters from command matches.
     */
    private function extractParameters(array $matches, array $pattern): array
    {
        $parameters = [];
        
        switch ($pattern['action']) {
            case 'temperature_adjust':
                if (isset($matches[4])) {
                    $parameters['temperature'] = (int) $matches[4];
                    $parameters['unit'] = 'celsius'; // Default
                }
                break;
                
            case 'wakeup_call':
                if (isset($matches[4])) {
                    $parameters['time'] = $matches[4];
                }
                break;
                
            case 'mark_room_clean':
                if (isset($matches[2])) {
                    $parameters['room_number'] = $matches[2];
                } elseif (isset($matches[3])) {
                    $parameters['room_number'] = $matches[3];
                }
                break;
        }
        
        return $parameters;
    }

    /**
     * Calculate confidence score for command recognition.
     */
    private function calculateConfidence(string $text, array $keywords): float
    {
        $text = strtolower($text);
        $matches = 0;
        
        foreach ($keywords as $keyword) {
            if (str_contains($text, strtolower($keyword))) {
                $matches++;
            }
        }
        
        $totalKeywords = count($keywords);
        if ($totalKeywords === 0) {
            return 0.0;
        }
        
        return min(1.0, $matches / $totalKeywords);
    }

    /**
     * Find best keyword match for unrecognized command.
     */
    private function findBestKeywordMatch(string $text, ?string $userType): ?array
    {
        $text = strtolower($text);
        $patterns = $this->getCommandPatterns($userType);
        $bestMatch = null;
        $bestScore = 0.0;
        
        foreach ($patterns as $pattern) {
            $score = $this->calculateConfidence($text, $pattern['keywords']);
            
            if ($score > $bestScore && $score > 0.3) { // Threshold for keyword matching
                $bestScore = $score;
                $bestMatch = $pattern;
                $bestMatch['confidence'] = $score;
            }
        }
        
        return $bestMatch;
    }

    /**
     * Execute the parsed command.
     */
    private function executeCommand(array $parsedCommand, $userId, $userType, array $context): array
    {
        $action = $parsedCommand['action'];
        $parameters = $parsedCommand['parameters'];
        
        switch ($action) {
            case 'lights_control':
                return $this->executeLightsControl($userId, $userType, $parameters, $context);
                
            case 'temperature_adjust':
                return $this->executeTemperatureAdjust($userId, $userType, $parameters, $context);
                
            case 'curtains_control':
                return $this->executeCurtainsControl($userId, $userType, $parameters, $context);
                
            case 'tv_control':
                return $this->executeTvControl($userId, $userType, $parameters, $context);
                
            case 'room_service_request':
                return $this->executeRoomServiceRequest($userId, $userType, $parameters, $context);
                
            case 'housekeeping_request':
                return $this->executeHousekeepingRequest($userId, $userType, $parameters, $context);
                
            case 'wakeup_call':
                return $this->executeWakeupCall($userId, $userType, $parameters, $context);
                
            case 'information_request':
                return $this->executeInformationRequest($userId, $userType, $parameters, $context);
                
            case 'emergency_assistance':
                return $this->executeEmergencyAssistance($userId, $userType, $parameters, $context);
                
            case 'check_room_status':
                return $this->executeCheckRoomStatus($userId, $userType, $parameters, $context);
                
            case 'mark_room_clean':
                return $this->executeMarkRoomClean($userId, $userType, $parameters, $context);
                
            case 'create_booking':
                return $this->executeCreateBooking($userId, $userType, $parameters, $context);
                
            default:
                return [
                    'success' => false,
                    'message' => 'Command not implemented yet',
                    'failure_reason' => 'not_implemented',
                ];
        }
    }

    /**
     * Execute lights control command.
     */
    private function executeLightsControl($userId, $userType, array $parameters, array $context): array
    {
        // In a real implementation, this would interface with IoT devices
        // For now, we'll simulate the action
        
        $commandText = $context['recognized_text'] ?? '';
        $isTurnOn = stripos($commandText, 'turn on') !== false || stripos($commandText, 'switch on') !== false;
        
        return [
            'success' => true,
            'message' => $isTurnOn ? 'Lights turned on successfully' : 'Lights turned off successfully',
            'action' => 'lights_control',
            'parameters' => [
                'state' => $isTurnOn ? 'on' : 'off',
            ],
            'device_response' => [
                'status' => 'success',
                'action' => $isTurnOn ? 'lights_on' : 'lights_off',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute temperature adjust command.
     */
    private function executeTemperatureAdjust($userId, $userType, array $parameters, array $context): array
    {
        $temperature = $parameters['temperature'] ?? 22; // Default to 22°C
        $unit = $parameters['unit'] ?? 'celsius';
        
        // In a real implementation, this would interface with HVAC system
        // For now, we'll simulate the action
        
        return [
            'success' => true,
            'message' => "Temperature set to {$temperature}°{$unit}",
            'action' => 'temperature_adjust',
            'parameters' => $parameters,
            'device_response' => [
                'status' => 'success',
                'target_temperature' => $temperature,
                'unit' => $unit,
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute room service request command.
     */
    private function executeRoomServiceRequest($userId, $userType, array $parameters, array $context): array
    {
        // Get guest information
        $guest = null;
        if ($userType === 'guest') {
            $guest = Guest::find($userId);
        }
        
        // In a real implementation, this would create a room service order
        // For now, we'll simulate the action
        
        return [
            'success' => true,
            'message' => 'Room service has been notified. They will contact you shortly.',
            'action' => 'room_service_request',
            'parameters' => $parameters,
            'notification' => [
                'type' => 'room_service_request',
                'guest_id' => $guest?->id,
                'guest_name' => $guest?->name,
                'room_number' => $this->getGuestRoomNumber($guest),
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute housekeeping request command.
     */
    private function executeHousekeepingRequest($userId, $userType, array $parameters, array $context): array
    {
        // Get guest information
        $guest = null;
        if ($userType === 'guest') {
            $guest = Guest::find($userId);
        }
        
        // In a real implementation, this would create a housekeeping task
        // For now, we'll simulate the action
        
        return [
            'success' => true,
            'message' => 'Housekeeping has been notified. They will attend to your request shortly.',
            'action' => 'housekeeping_request',
            'parameters' => $parameters,
            'notification' => [
                'type' => 'housekeeping_request',
                'guest_id' => $guest?->id,
                'guest_name' => $guest?->name,
                'room_number' => $this->getGuestRoomNumber($guest),
                'priority' => 'normal',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute wake-up call command.
     */
    private function executeWakeupCall($userId, $userType, array $parameters, array $context): array
    {
        $time = $parameters['time'] ?? '07:00';
        
        // Validate time format
        if (!preg_match('/^\d{1,2}(?::\d{2})?\s*(?:am|pm)?$/i', $time)) {
            return [
                'success' => false,
                'message' => 'Please specify a valid time for the wake-up call',
                'failure_reason' => 'invalid_time_format',
            ];
        }
        
        // Get guest information
        $guest = null;
        if ($userType === 'guest') {
            $guest = Guest::find($userId);
        }
        
        // In a real implementation, this would schedule a wake-up call
        // For now, we'll simulate the action
        
        return [
            'success' => true,
            'message' => "Wake-up call scheduled for {$time}",
            'action' => 'wakeup_call',
            'parameters' => $parameters,
            'notification' => [
                'type' => 'wakeup_call_scheduled',
                'guest_id' => $guest?->id,
                'guest_name' => $guest?->name,
                'room_number' => $this->getGuestRoomNumber($guest),
                'scheduled_time' => $time,
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Execute information request command.
     */
    private function executeInformationRequest($userId, $userType, array $parameters, array $context): array
    {
        $commandText = $context['recognized_text'] ?? '';
        $commandText = strtolower($commandText);
        
        $response = '';
        
        if (str_contains($commandText, 'checkout')) {
            $response = 'Checkout time is 12:00 PM. Late checkout may be available upon request.';
        } elseif (str_contains($commandText, 'gym')) {
            $response = 'The gym is located on the 3rd floor and is open from 6:00 AM to 10:00 PM daily.';
        } elseif (str_contains($commandText, 'pool')) {
            $response = 'The swimming pool is located on the rooftop and is open from 7:00 AM to 9:00 PM.';
        } elseif (str_contains($commandText, 'restaurant')) {
            $response = 'Our restaurant is on the ground floor, open from 7:00 AM to 11:00 PM. Breakfast is served from 7-10 AM, lunch from 12-3 PM, and dinner from 6-10 PM.';
        } else {
            $response = 'For more information, please visit the front desk or check the hotel directory in your room.';
        }
        
        return [
            'success' => true,
            'message' => $response,
            'action' => 'information_request',
            'parameters' => $parameters,
        ];
    }

    /**
     * Execute emergency assistance command.
     */
    private function executeEmergencyAssistance($userId, $userType, array $parameters, array $context): array
    {
        // Get guest information
        $guest = null;
        if ($userType === 'guest') {
            $guest = Guest::find($userId);
        }
        
        // In a real implementation, this would trigger emergency protocols
        // For now, we'll simulate the action
        
        return [
            'success' => true,
            'message' => 'Emergency assistance has been alerted. Security and medical staff are on their way.',
            'action' => 'emergency_assistance',
            'parameters' => $parameters,
            'emergency_alert' => [
                'type' => 'emergency_assistance',
                'guest_id' => $guest?->id,
                'guest_name' => $guest?->name,
                'room_number' => $this->getGuestRoomNumber($guest),
                'priority' => 'high',
                'timestamp' => now()->toIso8601String(),
                'responders_notified' => ['security', 'medical', 'front_desk'],
            ],
        ];
    }

    /**
     * Execute check room status command (staff only).
     */
    private function executeCheckRoomStatus($userId, $userType, array $parameters, array $context): array
    {
        if ($userType !== 'staff') {
            return [
                'success' => false,
                'message' => 'This command is only available to staff members',
                'failure_reason' => 'permission_denied',
            ];
        }
        
        // In a real implementation, this would fetch room status from database
        // For now, we'll simulate the action
        
        return [
            'success' => true,
            'message' => 'Room status report generated',
            'action' => 'check_room_status',
            'parameters' => $parameters,
            'report' => [
                'total_rooms' => 150,
                'occupied' => 120,
                'vacant' => 25,
                'maintenance' => 5,
                'occupancy_rate' => '80%',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Get guest room number.
     */
    private function getGuestRoomNumber(?Guest $guest): ?string
    {
        if (!$guest) {
            return null;
        }
        
        // Get active booking for guest
        $booking = Booking::where('guest_id', $guest->id)
            ->where('check_in', '<=', now())
            ->where('check_out', '>=', now())
            ->with('room')
            ->first();
            
        return $booking?->room?->room_number;
    }

    /**
     * Get command suggestions for a user type.
     */
    public function getCommandSuggestions(?string $userType = 'guest'): array
    {
        return VoiceCommandLog::getCommonCommands($userType);
    }

    /**
     * Get voice command statistics.
     */
    public function getStatistics($hotelId = null): array
    {
        $cacheKey = "voice_command_statistics" . ($hotelId ? "_{$hotelId}" : '');
        
        return Cache::remember($cacheKey, 600, function () use ($hotelId) {
            $query = VoiceCommandLog::query();
            
            if ($hotelId) {
                // Filter by hotel if applicable
                // This would need to be adjusted based on your data structure
            }

            $totalCommands = $query->count();
            $successfulCommands = $query->clone()->where('success', true)->count();
            $failedCommands = $totalCommands - $successfulCommands;
            
            // Commands by user type
            $byUserType = $query->clone()
                ->selectRaw('user_type, COUNT(*) as count')
                ->groupBy('user_type')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->user_type => $item->count];
                })
                ->toArray();

            // Most common actions
            $commonActions = $query->clone()
                ->selectRaw('action_taken, COUNT(*) as count')
                ->whereNotNull('action_taken')
                ->groupBy('action_taken')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    return [
                        'action' => $item->action_taken,
                        'action_formatted' => (new VoiceCommandLog())->getActionTakenFormattedAttribute(),
                        'count' => $item->count,
                    ];
                })
                ->toArray();

            // Success rate over time (last 7 days)
            $successRateData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $dayQuery = VoiceCommandLog::whereDate('created_at', $date);
                
                if ($hotelId) {
                    // Filter by hotel
                }
                
                $dayTotal = $dayQuery->count();
                $daySuccessful = $dayQuery->clone()->where('success', true)->count();
                
                $successRateData[] = [
                    'date' => $date,
                    'total' => $dayTotal,
                    'successful' => $daySuccessful,
                    'success_rate' => $dayTotal > 0 ? round(($daySuccessful / $dayTotal) * 100, 2) : 0,
                ];
            }

            return [
                'total_commands' => $totalCommands,
                'successful_commands' => $successfulCommands,
                'failed_commands' => $failedCommands,
                'success_rate' => $totalCommands > 0 ? round(($successfulCommands / $totalCommands) * 100, 2) : 0,
                'by_user_type' => $byUserType,
                'common_actions' => $commonActions,
                'success_rate_trend' => $successRateData,
                'top_users' => $this->getTopUsers($hotelId),
            ];
        });
    }

    /**
     * Get top users by command usage.
     */
    private function getTopUsers(?int $hotelId, int $limit = 10): array
    {
        $query = VoiceCommandLog::selectRaw('user_id, user_type, COUNT(*) as command_count, SUM(CASE WHEN success = 1 THEN 1 ELSE 0 END) as success_count')
            ->whereNotNull('user_id')
            ->groupBy('user_id', 'user_type')
            ->orderBy('command_count', 'desc')
            ->limit($limit);
            
        if ($hotelId) {
            // Filter by hotel if applicable
        }

        return $query->get()
            ->map(function ($item) {
                return [
                    'user_id' => $item->user_id,
                    'user_type' => $item->user_type,
                    'user_type_formatted' => (new VoiceCommandLog())->getUserTypeFormattedAttribute(),
                    'command_count' => $item->command_count,
                    'success_count' => $item->success_count,
                    'success_rate' => $item->command_count > 0 ? round(($item->success_count / $item->command_count) * 100, 2) : 0,
                ];
            })
            ->toArray();
    }

    // Other execute methods would be implemented similarly
    private function executeCurtainsControl_dup2($userId, $userType, array $parameters, array $context): array
    {
        return [
            'success' => true,
            'message' => 'Curtains control command executed',
            'action' => 'curtains_control',
            'parameters' => $parameters,
        ];
    }

    private function executeTvControl_dup2($userId, $userType, array $parameters, array $context): array
    {
        return [
            'success' => true,
            'message' => 'TV control command executed',
            'action' => 'tv_control',
            'parameters' => $parameters,
        ];
    }

    private function executeMarkRoomClean_dup2($userId, $userType, array $parameters, array $context): array
    {
        return [
            'success' => true,
            'message' => 'Room marked as clean',
            'action' => 'mark_room_clean',
            'parameters' => $parameters,
        ];
    }

    private function executeCreateBooking($userId, $userType, array $parameters, array $context): array
    {
        return [
            'success' => true,
            'message' => 'Booking creation initiated',
            'action' => 'create_booking',
            'parameters' => $parameters,
        ];
    }
}