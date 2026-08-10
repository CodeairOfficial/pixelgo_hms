<?php

namespace App\Services;

use App\Models\InAppChatMessage;
use App\Models\Guest;
use App\Models\Staff;
use App\Models\Room;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ChatService
{
    /**
     * Send a chat message.
     */
    public function sendMessage(array $data): InAppChatMessage
    {
        $message = InAppChatMessage::sendMessage($data);

        // Clear cache for chat participants
        $this->clearChatCache(
            $data['sender_id'],
            $data['sender_type'],
            $data['receiver_id'],
            $data['receiver_type'],
            $data['chat_type'] ?? 'direct'
        );

        Log::info('Chat message sent', [
            'message_id' => $message->id,
            'sender' => "{$data['sender_type']}:{$data['sender_id']}",
            'receiver' => "{$data['receiver_type']}:{$data['receiver_id']}",
            'chat_type' => $data['chat_type'] ?? 'direct',
        ]);

        return $message;
    }

    /**
     * Get chat history between two users.
     */
    public function getChatHistory($senderId, $senderType, $receiverId, $receiverType, $chatType = 'direct', $limit = 50, $offset = 0): array
    {
        $cacheKey = "chat_history_{$senderId}_{$senderType}_{$receiverId}_{$receiverType}_{$chatType}_{$limit}_{$offset}";
        
        return Cache::remember($cacheKey, 300, function () use ($senderId, $senderType, $receiverId, $receiverType, $chatType, $limit, $offset) {
            $messages = InAppChatMessage::forChat($senderId, $senderType, $receiverId, $receiverType, $chatType)
                ->with(['sender', 'receiver'])
                ->orderBy('created_at', 'desc')
                ->offset($offset)
                ->limit($limit)
                ->get()
                ->reverse()
                ->values();

            return $messages->map(function ($message) use ($senderId, $senderType) {
                return $this->formatMessage($message, $senderId, $senderType);
            })->toArray();
        });
    }

    /**
     * Get unread messages for a user.
     */
    public function getUnreadMessages($userId, $userType): array
    {
        $cacheKey = "unread_messages_{$userId}_{$userType}";
        
        return Cache::remember($cacheKey, 60, function () use ($userId, $userType) {
            $messages = InAppChatMessage::where('receiver_id', $userId)
                ->where('receiver_type', $userType)
                ->where('is_read', false)
                ->with(['sender', 'receiver'])
                ->orderBy('created_at', 'desc')
                ->limit(100)
                ->get();

            return $messages->map(function ($message) use ($userId, $userType) {
                return $this->formatMessage($message, $userId, $userType);
            })->toArray();
        });
    }

    /**
     * Mark messages as read.
     */
    public function markAsRead($messageIds, $userId, $userType): int
    {
        $count = InAppChatMessage::whereIn('id', $messageIds)
            ->where('receiver_id', $userId)
            ->where('receiver_type', $userType)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        if ($count > 0) {
            // Clear cache
            Cache::forget("unread_messages_{$userId}_{$userType}");
            
            Log::info('Messages marked as read', [
                'user' => "{$userType}:{$userId}",
                'message_count' => $count,
                'message_ids' => $messageIds,
            ]);
        }

        return $count;
    }

    /**
     * Get recent conversations for a user.
     */
    public function getRecentConversations($userId, $userType, $limit = 20): array
    {
        $cacheKey = "recent_conversations_{$userId}_{$userType}_{$limit}";
        
        return Cache::remember($cacheKey, 300, function () use ($userId, $userType, $limit) {
            // Get distinct conversation partners
            $sentMessages = InAppChatMessage::where('sender_id', $userId)
                ->where('sender_type', $userType)
                ->select('receiver_id', 'receiver_type')
                ->distinct();

            $receivedMessages = InAppChatMessage::where('receiver_id', $userId)
                ->where('receiver_type', $userType)
                ->select('sender_id', 'sender_type')
                ->distinct();

            // Combine and get unique conversation partners
            $conversationPartners = $sentMessages->union($receivedMessages)->get();

            $conversations = [];

            foreach ($conversationPartners as $partner) {
                $partnerId = $partner->receiver_id ?? $partner->sender_id;
                $partnerType = $partner->receiver_type ?? $partner->sender_type;

                // Get last message in this conversation
                $lastMessage = InAppChatMessage::forChat($userId, $userType, $partnerId, $partnerType)
                    ->with(['sender', 'receiver'])
                    ->orderBy('created_at', 'desc')
                    ->first();

                if ($lastMessage) {
                    $conversations[] = [
                        'partner_id' => $partnerId,
                        'partner_type' => $partnerType,
                        'partner_name' => $this->getPartnerName($partnerId, $partnerType),
                        'last_message' => $this->formatMessage($lastMessage, $userId, $userType),
                        'unread_count' => $this->getUnreadCount($userId, $userType, $partnerId, $partnerType),
                        'last_activity' => $lastMessage->created_at->toIso8601String(),
                    ];
                }
            }

            // Sort by last activity
            usort($conversations, function ($a, $b) {
                return strtotime($b['last_activity']) - strtotime($a['last_activity']);
            });

            return array_slice($conversations, 0, $limit);
        });
    }

    /**
     * Get group chat messages.
     */
    public function getGroupChatMessages($groupId, $groupType = 'room', $limit = 50, $offset = 0): array
    {
        $cacheKey = "group_chat_{$groupId}_{$groupType}_{$limit}_{$offset}";
        
        return Cache::remember($cacheKey, 300, function () use ($groupId, $groupType, $limit, $offset) {
            $messages = InAppChatMessage::forGroup($groupId, $groupType)
                ->with(['sender', 'receiver'])
                ->orderBy('created_at', 'desc')
                ->offset($offset)
                ->limit($limit)
                ->get()
                ->reverse()
                ->values();

            return $messages->map(function ($message) {
                return [
                    'id' => $message->id,
                    'sender' => $message->sender ? [
                        'id' => $message->sender->id,
                        'type' => $message->sender_type,
                        'name' => $this->getPartnerName($message->sender_id, $message->sender_type),
                    ] : null,
                    'message' => $message->message,
                    'message_type' => $message->message_type,
                    'message_type_formatted' => $message->message_type_formatted,
                    'attachments' => $message->attachments,
                    'has_attachments' => $message->hasAttachments(),
                    'first_attachment_url' => $message->first_attachment_url,
                    'is_read' => $message->is_read,
                    'is_delivered' => $message->is_delivered,
                    'created_at' => $message->created_at->toIso8601String(),
                    'time_ago' => $message->created_at->diffForHumans(),
                ];
            })->toArray();
        });
    }

    /**
     * Send system notification to a user.
     */
    public function sendSystemNotification($receiverId, $receiverType, string $message, array $metadata = []): InAppChatMessage
    {
        $notification = InAppChatMessage::sendSystemNotification($receiverId, $receiverType, $message, $metadata);

        Log::info('System notification sent', [
            'notification_id' => $notification->id,
            'receiver' => "{$receiverType}:{$receiverId}",
            'message' => $message,
        ]);

        return $notification;
    }

    /**
     * Get chat statistics.
     */
    public function getStatistics($hotelId = null): array
    {
        $cacheKey = "chat_statistics" . ($hotelId ? "_{$hotelId}" : '');
        
        return Cache::remember($cacheKey, 600, function () use ($hotelId) {
            $query = InAppChatMessage::query();
            
            if ($hotelId) {
                // Filter by hotel if applicable
                // This would need to be adjusted based on your data structure
            }

            $totalMessages = $query->count();
            $todayMessages = $query->clone()->whereDate('created_at', today())->count();
            $unreadMessages = $query->clone()->where('is_read', false)->count();
            $systemMessages = $query->clone()->where('sender_type', 'system')->count();

            // Message types distribution
            $messageTypes = $query->clone()
                ->selectRaw('message_type, COUNT(*) as count')
                ->groupBy('message_type')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->message_type => $item->count];
                })
                ->toArray();

            // Chat types distribution
            $chatTypes = $query->clone()
                ->selectRaw('chat_type, COUNT(*) as count')
                ->groupBy('chat_type')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->chat_type => $item->count];
                })
                ->toArray();

            return [
                'total_messages' => $totalMessages,
                'today_messages' => $todayMessages,
                'unread_messages' => $unreadMessages,
                'system_messages' => $systemMessages,
                'message_types' => $messageTypes,
                'chat_types' => $chatTypes,
                'avg_messages_per_day' => $this->getAverageMessagesPerDay($hotelId),
                'busiest_hours' => $this->getBusiestHours($hotelId),
            ];
        });
    }

    /**
     * Format a message for API response.
     */
    private function formatMessage(InAppChatMessage $message, $userId, $userType): array
    {
        $isSender = $message->sender_id == $userId && $message->sender_type == $userType;

        return [
            'id' => $message->id,
            'is_sender' => $isSender,
            'sender' => $message->sender ? [
                'id' => $message->sender->id,
                'type' => $message->sender_type,
                'name' => $this->getPartnerName($message->sender_id, $message->sender_type),
            ] : null,
            'receiver' => $message->receiver ? [
                'id' => $message->receiver->id,
                'type' => $message->receiver_type,
                'name' => $this->getPartnerName($message->receiver_id, $message->receiver_type),
            ] : null,
            'message' => $message->message,
            'message_type' => $message->message_type,
            'message_type_formatted' => $message->message_type_formatted,
            'chat_type' => $message->chat_type,
            'chat_type_formatted' => $message->chat_type_formatted,
            'attachments' => $message->attachments,
            'has_attachments' => $message->hasAttachments(),
            'first_attachment_url' => $message->first_attachment_url,
            'is_read' => $message->is_read,
            'read_at' => $message->read_at?->toIso8601String(),
            'is_delivered' => $message->is_delivered,
            'delivered_at' => $message->delivered_at?->toIso8601String(),
            'created_at' => $message->created_at->toIso8601String(),
            'time_ago' => $message->created_at->diffForHumans(),
        ];
    }

    /**
     * Get partner name for display.
     */
    private function getPartnerName($id, $type): string
    {
        if ($type === 'guest') {
            $guest = Guest::find($id);
            return $guest ? $guest->name : 'Guest';
        }

        if ($type === 'staff') {
            $staff = Staff::find($id);
            return $staff ? $staff->name : 'Staff Member';
        }

        if ($type === 'room') {
            $room = Room::find($id);
            return $room ? "Room {$room->room_number}" : 'Room';
        }

        if ($type === 'system') {
            return 'System';
        }

        return 'Unknown';
    }

    /**
     * Get unread message count for a specific conversation.
     */
    private function getUnreadCount($userId, $userType, $partnerId, $partnerType): int
    {
        return InAppChatMessage::forChat($userId, $userType, $partnerId, $partnerType)
            ->where('receiver_id', $userId)
            ->where('receiver_type', $userType)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Clear cache for a chat conversation.
     */
    private function clearChatCache($senderId, $senderType, $receiverId, $receiverType, $chatType): void
    {
        $patterns = [
            "chat_history_{$senderId}_{$senderType}_{$receiverId}_{$receiverType}_{$chatType}_*",
            "chat_history_{$receiverId}_{$receiverType}_{$senderId}_{$senderType}_{$chatType}_*",
            "unread_messages_{$senderId}_{$senderType}",
            "unread_messages_{$receiverId}_{$receiverType}",
            "recent_conversations_{$senderId}_{$senderType}_*",
            "recent_conversations_{$receiverId}_{$receiverType}_*",
        ];

        foreach ($patterns as $pattern) {
            Cache::forget($pattern);
        }
    }

    /**
     * Get average messages per day.
     */
    private function getAverageMessagesPerDay(?int $hotelId): float
    {
        $query = InAppChatMessage::query();
        
        if ($hotelId) {
            // Filter by hotel if applicable
        }

        $totalMessages = $query->count();
        $firstMessage = $query->orderBy('created_at')->first();
        
        if (!$firstMessage || $totalMessages === 0) {
            return 0;
        }

        $daysDiff = now()->diffInDays($firstMessage->created_at);
        
        if ($daysDiff === 0) {
            return $totalMessages;
        }

        return round($totalMessages / $daysDiff, 2);
    }

    /**
     * Get busiest hours for chat.
     */
    private function getBusiestHours(?int $hotelId): array
    {
        $query = InAppChatMessage::query();
        
        if ($hotelId) {
            // Filter by hotel if applicable
        }

        $hourlyData = $query->selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
            ->groupBy('hour')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        return $hourlyData->map(function ($item) {
            return [
                'hour' => $item->hour,
                'hour_formatted' => sprintf('%02d:00', $item->hour),
                'count' => $item->count,
            ];
        })->toArray();
    }
}