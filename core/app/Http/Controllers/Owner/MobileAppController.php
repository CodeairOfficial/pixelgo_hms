<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\DigitalKeyService;
use App\Services\ChatService;
use App\Services\VoiceCommandService;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class MobileAppController extends Controller
{
    protected $digitalKeyService;
    protected $chatService;
    protected $voiceCommandService;

    public function __construct(
        DigitalKeyService $digitalKeyService,
        ChatService $chatService,
        VoiceCommandService $voiceCommandService
    ) {
        $this->digitalKeyService = $digitalKeyService;
        $this->chatService = $chatService;
        $this->voiceCommandService = $voiceCommandService;
    }

    /**
     * Get digital keys for a guest.
     */
    public function getDigitalKeys(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'guest_id' => 'required|exists:guests,id',
            'active_only' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $guest = Guest::find($request->guest_id);
        $activeOnly = $request->boolean('active_only', true);

        $keys = $this->digitalKeyService->getGuestKeys($guest, $activeOnly);

        return response()->json([
            'success' => true,
            'message' => 'Digital keys retrieved successfully',
            'data' => $keys,
        ]);
    }

    /**
     * Validate a digital key for room access.
     */
    public function validateDigitalKey(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key_hash' => 'required|string',
            'room_id' => 'required|exists:rooms,id',
            'access_method' => 'nullable|string|in:qr_scan,nfc_tap,pin_entry,mobile_app,web',
            'device_id' => 'nullable|string',
            'device_type' => 'nullable|string|in:android,ios,web',
            'location' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $context = [
            'access_method' => $request->access_method,
            'device_id' => $request->device_id,
            'device_type' => $request->device_type,
            'ip_address' => $request->ip(),
            'location' => $request->location,
        ];

        $result = $this->digitalKeyService->validateKey(
            $request->key_hash,
            $request->room_id,
            $context
        );

        return response()->json([
            'success' => $result['valid'],
            'message' => $result['message'],
            'data' => $result,
        ], $result['valid'] ? 200 : 403);
    }

    /**
     * Generate digital keys for a booking.
     */
    public function generateDigitalKeys(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'required|exists:bookings,id',
            'key_types' => 'nullable|array',
            'key_types.*' => 'in:qr,nfc,pin,mobile',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $booking = Booking::find($request->booking_id);
        $keyTypes = $request->key_types ?? ['qr', 'mobile'];

        $keys = $this->digitalKeyService->generateKeysForBooking($booking, $keyTypes);

        return response()->json([
            'success' => true,
            'message' => 'Digital keys generated successfully',
            'data' => [
                'booking_id' => $booking->id,
                'booking_reference' => $booking->booking_reference,
                'keys_generated' => count($keys),
                'keys' => $keys,
            ],
        ]);
    }

    /**
     * Get chat history.
     */
    public function getChatHistory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sender_id' => 'required',
            'sender_type' => 'required|in:guest,staff,admin,system',
            'receiver_id' => 'required',
            'receiver_type' => 'required|in:guest,staff,admin,room,department',
            'chat_type' => 'nullable|in:direct,group,room,department,support',
            'limit' => 'nullable|integer|min:1|max:100',
            'offset' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $history = $this->chatService->getChatHistory(
            $request->sender_id,
            $request->sender_type,
            $request->receiver_id,
            $request->receiver_type,
            $request->chat_type ?? 'direct',
            $request->limit ?? 50,
            $request->offset ?? 0
        );

        return response()->json([
            'success' => true,
            'message' => 'Chat history retrieved successfully',
            'data' => $history,
        ]);
    }

    /**
     * Send a chat message.
     */
    public function sendChatMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sender_id' => 'required',
            'sender_type' => 'required|in:guest,staff,admin,system',
            'receiver_id' => 'required',
            'receiver_type' => 'required|in:guest,staff,admin,room,department',
            'message' => 'required|string|max:2000',
            'message_type' => 'nullable|in:text,image,file,location,system',
            'chat_type' => 'nullable|in:direct,group,room,department,support',
            'attachments' => 'nullable|array',
            'attachments.*' => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $messageData = [
            'sender_id' => $request->sender_id,
            'sender_type' => $request->sender_type,
            'receiver_id' => $request->receiver_id,
            'receiver_type' => $request->receiver_type,
            'message' => $request->message,
            'message_type' => $request->message_type ?? 'text',
            'chat_type' => $request->chat_type ?? 'direct',
            'attachments' => $request->attachments,
            'metadata' => $request->metadata ?? [],
        ];

        $message = $this->chatService->sendMessage($messageData);

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'data' => [
                'message_id' => $message->id,
                'sent_at' => $message->created_at->toIso8601String(),
                'is_delivered' => $message->is_delivered,
                'is_read' => $message->is_read,
            ],
        ]);
    }

    /**
     * Get unread messages.
     */
    public function getUnreadMessages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'user_type' => 'required|in:guest,staff,admin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $messages = $this->chatService->getUnreadMessages(
            $request->user_id,
            $request->user_type
        );

        return response()->json([
            'success' => true,
            'message' => 'Unread messages retrieved successfully',
            'data' => [
                'total_unread' => count($messages),
                'messages' => $messages,
            ],
        ]);
    }

    /**
     * Mark messages as read.
     */
    public function markMessagesAsRead(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message_ids' => 'required|array',
            'message_ids.*' => 'integer|exists:in_app_chat_messages,id',
            'user_id' => 'required',
            'user_type' => 'required|in:guest,staff,admin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $count = $this->chatService->markAsRead(
            $request->message_ids,
            $request->user_id,
            $request->user_type
        );

        return response()->json([
            'success' => true,
            'message' => "{$count} messages marked as read",
            'data' => [
                'marked_count' => $count,
            ],
        ]);
    }

    /**
     * Get recent conversations.
     */
    public function getRecentConversations(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'user_type' => 'required|in:guest,staff,admin',
            'limit' => 'nullable|integer|min:1|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $conversations = $this->chatService->getRecentConversations(
            $request->user_id,
            $request->user_type,
            $request->limit ?? 20
        );

        return response()->json([
            'success' => true,
            'message' => 'Recent conversations retrieved successfully',
            'data' => $conversations,
        ]);
    }

    /**
     * Process voice command.
     */
    public function processVoiceCommand(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'command_text' => 'nullable|string|max:500',
            'recognized_text' => 'required|string|max:500',
            'user_id' => 'nullable',
            'user_type' => 'nullable|in:guest,staff,admin',
            'device_info' => 'nullable|array',
            'language' => 'nullable|string|size:2',
            'confidence_score' => 'nullable|numeric|min:0|max:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $commandData = [
            'command_text' => $request->command_text,
            'recognized_text' => $request->recognized_text,
            'user_id' => $request->user_id,
            'user_type' => $request->user_type,
            'metadata' => array_merge($request->metadata ?? [], [
                'device_info' => $request->device_info,
                'language' => $request->language ?? 'en',
                'confidence_score' => $request->confidence_score,
                'processing_time_ms' => null, // Will be calculated by service
            ]),
        ];

        $result = $this->voiceCommandService->processCommand($commandData);

        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result,
        ], $result['success'] ? 200 : 400);
    }

    /**
     * Get voice command suggestions.
     */
    public function getVoiceCommandSuggestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_type' => 'nullable|in:guest,staff,admin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $suggestions = $this->voiceCommandService->getCommandSuggestions(
            $request->user_type ?? 'guest'
        );

        return response()->json([
            'success' => true,
            'message' => 'Command suggestions retrieved successfully',
            'data' => [
                'user_type' => $request->user_type ?? 'guest',
                'suggestions' => $suggestions,
            ],
        ]);
    }

    /**
     * Record mobile check-in.
     */
    public function recordMobileCheckin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'required|exists:bookings,id',
            'device_id' => 'nullable|string',
            'device_type' => 'nullable|string|in:android,ios,web',
            'location' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $booking = Booking::find($request->booking_id);

        // Check if booking can be checked in
        if ($booking->status !== 'confirmed') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is not in a state that allows check-in',
            ], 400);
        }

        // Update booking status
        $booking->update([
            'status' => 'checked_in',
            'actual_check_in' => now(),
        ]);

        // Record check-in log
        $logData = [
            'device_id' => $request->device_id,
            'device_type' => $request->device_type,
            'ip_address' => $request->ip(),
            'location' => $request->location,
            'metadata' => $request->metadata ?? [],
        ];

        // This would use the MobileCheckinCheckoutLog model
        // For now, we'll return success
        // $log = MobileCheckinCheckoutLog::recordCheckin($booking, $logData);

        return response()->json([
            'success' => true,
            'message' => 'Mobile check-in recorded successfully',
            'data' => [
                'booking_id' => $booking->id,
                'booking_reference' => $booking->booking_reference,
                'check_in_time' => now()->toIso8601String(),
                'room_number' => $booking->room->room_number ?? null,
                'guest_name' => $booking->guest->name ?? null,
            ],
        ]);
    }

    /**
     * Record mobile check-out.
     */
    public function recordMobileCheckout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'required|exists:bookings,id',
            'device_id' => 'nullable|string',
            'device_type' => 'nullable|string|in:android,ios,web',
            'location' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $booking = Booking::find($request->booking_id);

        // Check if booking can be checked out
        if ($booking->status !== 'checked_in') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is not checked in',
            ], 400);
        }

        // Update booking status
        $booking->update([
            'status' => 'checked_out',
            'actual_check_out' => now(),
        ]);

        // Record check-out log
        $logData = [
            'device_id' => $request->device_id,
            'device_type' => $request->device_type,
            'ip_address' => $request->ip(),
            'location' => $request->location,
            'metadata' => $request->metadata ?? [],
        ];

        // This would use the MobileCheckinCheckoutLog model
        // For now, we'll return success
        // $log = MobileCheckinCheckoutLog::recordCheckout($booking, $logData);

        return response()->json([
            'success' => true,
            'message' => 'Mobile check-out recorded successfully',
            'data' => [
                'booking_id' => $booking->id,
                'booking_reference' => $booking->booking_reference,
                'check_out_time' => now()->toIso8601String(),
                'room_number' => $booking->room->room_number ?? null,
                'guest_name' => $booking->guest->name ?? null,
                'stay_duration' => $booking->check_in->diffInDays($booking->check_out),
            ],
        ]);
    }

    /**
     * Get mobile app statistics.
     */
    public function getStatistics(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hotel_id' => 'nullable|exists:hotels,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $hotelId = $request->hotel_id;

        $digitalKeyStats = $this->digitalKeyService->getStatistics($hotelId);
        $chatStats = $this->chatService->getStatistics($hotelId);
        $voiceCommandStats = $this->voiceCommandService->getStatistics($hotelId);

        return response()->json([
            'success' => true,
            'message' => 'Mobile app statistics retrieved successfully',
            'data' => [
                'digital_keys' => $digitalKeyStats,
                'chat' => $chatStats,
                'voice_commands' => $voiceCommandStats,
                'summary' => [
                    'total_digital_keys' => $digitalKeyStats['keys']['total'] ?? 0,
                    'total_chat_messages' => $chatStats['total_messages'] ?? 0,
                    'total_voice_commands' => $voiceCommandStats['total_commands'] ?? 0,
                    'active_features' => [
                        'digital_keys' => $digitalKeyStats['keys']['active'] ?? 0 > 0,
                        'chat' => $chatStats['total_messages'] ?? 0 > 0,
                        'voice_commands' => $voiceCommandStats['total_commands'] ?? 0 > 0,
                        'mobile_checkin' => true, // Assuming enabled
                        'mobile_checkout' => true, // Assuming enabled
                    ],
                ],
            ],
        ]);
    }

    /**
     * Get AR room preview data.
     */
    public function getARRoomPreview(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id' => 'required|exists:rooms,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $room = Room::with(['roomType', 'amenities', 'facilities'])
            ->find($request->room_id);

        // In a real implementation, this would provide AR-specific data
        // like 3D model URLs, marker images, etc.
        
        $arData = [
            'room' => [
                'id' => $room->id,
                'room_number' => $room->room_number,
                'floor' => $room->floor,
                'status' => $room->status,
            ],
            'room_type' => $room->roomType ? [
                'id' => $room->roomType->id,
                'name' => $room->roomType->name,
                'description' => $room->roomType->description,
                'size' => $room->roomType->size,
                'max_occupancy' => $room->roomType->max_occupancy,
                'base_price' => $room->roomType->base_price,
            ] : null,
            'amenities' => $room->amenities->map(function ($amenity) {
                return [
                    'id' => $amenity->id,
                    'name' => $amenity->name,
                    'icon' => $amenity->icon,
                    'description' => $amenity->description,
                ];
            }),
            'facilities' => $room->facilities->map(function ($facility) {
                return [
                    'id' => $facility->id,
                    'name' => $facility->name,
                    'icon' => $facility->icon,
                    'description' => $facility->description,
                ];
            }),
            'ar_resources' => [
                'model_url' => null, // Would be a URL to 3D model
                'marker_image' => null, // Would be a URL to AR marker
                'preview_images' => [], // Array of image URLs
                'dimensions' => [
                    'width' => $room->roomType->size ?? 0,
                    'length' => 0, // Would come from room data
                    'height' => 0, // Would come from room data
                ],
                'interactive_elements' => [
                    'bed' => true,
                    'desk' => true,
                    'tv' => true,
                    'bathroom' => true,
                    'closet' => true,
                ],
            ],
            'view_from' => [
                'entrance' => '360-degree view from entrance',
                'bed' => 'View from bed',
                'window' => 'View from window',
            ],
        ];

        return response()->json([
            'success' => true,
            'message' => 'AR room preview data retrieved successfully',
            'data' => $arData,
        ]);
    }
}