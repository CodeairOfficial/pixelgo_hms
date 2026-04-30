<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * Get chat conversations for authenticated user
     */
    public function conversations()
    {
        try {
            $user = auth('sanctum')->user();
            
            $conversations = [
                'conversations' => $this->getConversations($user),
                'unread_count' => $this->getUnreadCount($user),
                'recent_messages' => $this->getRecentMessages($user)
            ];

            $notify[] = 'Conversations retrieved successfully';
            return responseSuccess('conversations', $notify, $conversations);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to retrieve conversations: ' . $e->getMessage());
        }
    }

    /**
     * Get messages for specific conversation
     */
    public function messages($userId)
    {
        try {
            $user = auth('sanctum')->user();
            
            $messages = $this->getMessages($user, $userId);

            $notify[] = 'Messages retrieved successfully';
            return responseSuccess('messages', $notify, [
                'messages' => $messages,
                'other_user' => $this->getUserInfo($userId)
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to retrieve messages: ' . $e->getMessage());
        }
    }

    /**
     * Send message to user
     */
    public function send($userId, Request $request)
    {
        try {
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'message' => 'required|string|max:1000',
                'attachment' => 'sometimes|file|mimes:jpg,png,pdf,doc,docx|max:5120'
            ]);

            if ($validator->fails()) {
                return responseError('validation_error', $validator->errors());
            }

            $user = auth('sanctum')->user();
            
            // Upload attachment if exists
            $attachmentUrl = null;
            if ($request->hasFile('attachment')) {
                $attachmentUrl = $this->uploadAttachment($request->file('attachment'));
            }
            
            // Create message using Eloquent
            $messageData = [
                'sender_id' => $user->id,
                'sender_type' => 'user',
                'receiver_id' => $userId,
                'receiver_type' => 'admin', // Default to admin for now, could be dynamic
                'chat_type' => 'direct',
                'message_type' => $attachmentUrl ? 'image' : 'text', // Simple heuristic
                'message' => $request->message,
                'attachments' => $attachmentUrl ? [$attachmentUrl] : null,
            ];

            $chatMessage = \App\Models\InAppChatMessage::sendMessage($messageData);

            // Format response
            $message = [
                'id' => $chatMessage->id,
                'sender_id' => $chatMessage->sender_id,
                'receiver_id' => $chatMessage->receiver_id,
                'message' => $chatMessage->message,
                'attachment' => $chatMessage->first_attachment_url,
                'sent_at' => $chatMessage->created_at->toDateTimeString(),
                'read' => false
            ];

            $notify[] = 'Message sent successfully';
            return responseSuccess('message_sent', $notify, [
                'message' => $message
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to send message: ' . $e->getMessage());
        }
    }

    /**
     * Mark messages as read
     */
    public function markAsRead($userId)
    {
        try {
            $user = auth('sanctum')->user();
            
            // Mark messages as read
            $markedCount = $this->markMessagesAsRead($user, $userId);

            $notify[] = 'Messages marked as read';
            return responseSuccess('messages_read', $notify, [
                'marked_count' => $markedCount
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to mark messages as read: ' . $e->getMessage());
        }
    }

    /**
     * Helper methods
     */
    private function getConversations($user)
    {
        // Get distinct conversations from InAppChatMessage
        $conversations = \App\Models\InAppChatMessage::where(function($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->where('sender_type', 'user');
            })
            ->orWhere(function($q) use ($user) {
                $q->where('receiver_id', $user->id)
                  ->where('receiver_type', 'user');
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function($msg) use ($user) {
                return $msg->sender_id == $user->id ? $msg->receiver_id : $msg->sender_id;
            });

        $result = [];
        foreach ($conversations as $otherUserId => $messages) {
            $lastMessage = $messages->first();
            $otherUser = $this->getUserInfo($otherUserId);
            
            $unreadCount = $messages->where('receiver_id', $user->id)
                                  ->where('receiver_type', 'user')
                                  ->where('is_read', false)
                                  ->count();

            $result[] = [
                'user_id' => $otherUserId,
                'name' => $otherUser['name'],
                'avatar' => $otherUser['avatar'] ?? null,
                'last_message' => $lastMessage->message,
                'last_message_time' => $lastMessage->created_at->toDateTimeString(),
                'unread_count' => $unreadCount
            ];
        }
        
        // If no real conversations, provide fallback support user
        if (empty($result)) {
            $result[] = [
                'user_id' => 1, // Default support admin ID
                'name' => 'Support Team',
                'avatar' => null,
                'last_message' => 'How can we help you today?',
                'last_message_time' => now()->toDateTimeString(),
                'unread_count' => 0
            ];
        }

        return $result;
    }

    private function getUnreadCount($user)
    {
        return \App\Models\InAppChatMessage::where('receiver_id', $user->id)
            ->where('receiver_type', 'user')
            ->where('is_read', false)
            ->count();
    }

    private function getRecentMessages($user)
    {
        $messages = \App\Models\InAppChatMessage::where('receiver_id', $user->id)
            ->where('receiver_type', 'user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($msg) {
                $sender = $this->getUserInfo($msg->sender_id);
                return [
                    'id' => $msg->id,
                    'sender_id' => $msg->sender_id,
                    'sender_name' => $sender['name'],
                    'message' => $msg->message,
                    'time' => $msg->created_at->toDateTimeString(),
                    'read' => $msg->is_read
                ];
            });
            
        return $messages->toArray();
    }

    private function getMessages($user, $otherUserId)
    {
        $messages = \App\Models\InAppChatMessage::where(function($q) use ($user, $otherUserId) {
                $q->where('sender_id', $user->id)
                  ->where('sender_type', 'user')
                  ->where('receiver_id', $otherUserId);
            })
            ->orWhere(function($q) use ($user, $otherUserId) {
                $q->where('receiver_id', $user->id)
                  ->where('receiver_type', 'user')
                  ->where('sender_id', $otherUserId);
            })
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($msg) {
                return [
                    'id' => $msg->id,
                    'sender_id' => $msg->sender_id,
                    'message' => $msg->message,
                    'attachment' => $msg->first_attachment_url,
                    'time' => $msg->created_at->toDateTimeString(),
                    'read' => $msg->is_read
                ];
            });
            
        return $messages->toArray();
    }

    private function getUserInfo($userId)
    {
        // Try to find the user in Admin or Staff
        $admin = \App\Models\Admin::find($userId);
        if ($admin) {
            return ['id' => $admin->id, 'name' => $admin->name ?? 'Admin', 'role' => 'admin'];
        }
        
        $staff = \App\Models\Staff::find($userId);
        if ($staff) {
            return ['id' => $staff->id, 'name' => $staff->fullname ?? 'Staff', 'role' => 'staff'];
        }
        
        return ['id' => $userId, 'name' => 'Support Team', 'role' => 'support'];
    }

    private function markMessagesAsRead($user, $otherUserId)
    {
        return \App\Models\InAppChatMessage::where('receiver_id', $user->id)
            ->where('receiver_type', 'user')
            ->where('sender_id', $otherUserId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
    }

    private function uploadAttachment($file)
    {
        $path = 'chat/attachments/' . date('Y/m/d');
        $filename = time() . '_' . $file->getClientOriginalName();
        
        $file->storeAs($path, $filename, 'public');
        
        return $path . '/' . $filename;
    }
}