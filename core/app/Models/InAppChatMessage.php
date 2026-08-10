<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InAppChatMessage extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sender_id',
        'sender_type',
        'receiver_id',
        'receiver_type',
        'chat_type',
        'message_type',
        'message',
        'attachments',
        'is_read',
        'read_at',
        'is_delivered',
        'delivered_at',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'attachments' => 'array',
        'is_read' => 'boolean',
        'is_delivered' => 'boolean',
        'read_at' => 'datetime',
        'delivered_at' => 'datetime',
        'metadata' => 'array',
    ];

    /**
     * Get the sender of the message.
     */
    public function sender()
    {
        return $this->morphTo('sender');
    }

    /**
     * Get the receiver of the message.
     */
    public function receiver()
    {
        return $this->morphTo('receiver');
    }

    /**
     * Scope a query to only include unread messages.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope a query to only include messages for a specific chat.
     */
    public function scopeForChat($query, $senderId, $senderType, $receiverId, $receiverType, $chatType = 'direct')
    {
        return $query->where('chat_type', $chatType)
            ->where(function ($q) use ($senderId, $senderType, $receiverId, $receiverType) {
                $q->where(function ($sub) use ($senderId, $senderType, $receiverId, $receiverType) {
                    $sub->where('sender_id', $senderId)
                        ->where('sender_type', $senderType)
                        ->where('receiver_id', $receiverId)
                        ->where('receiver_type', $receiverType);
                })->orWhere(function ($sub) use ($senderId, $senderType, $receiverId, $receiverType) {
                    $sub->where('sender_id', $receiverId)
                        ->where('sender_type', $receiverType)
                        ->where('receiver_id', $senderId)
                        ->where('receiver_type', $senderType);
                });
            });
    }

    /**
     * Scope a query to only include messages for a group chat.
     */
    public function scopeForGroup($query, $groupId, $groupType = 'room')
    {
        return $query->where('chat_type', 'group')
            ->where('receiver_id', $groupId)
            ->where('receiver_type', $groupType);
    }

    /**
     * Mark the message as read.
     */
    public function markAsRead(): bool
    {
        if (!$this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
            return true;
        }
        return false;
    }

    /**
     * Mark the message as delivered.
     */
    public function markAsDelivered(): bool
    {
        if (!$this->is_delivered) {
            $this->update([
                'is_delivered' => true,
                'delivered_at' => now(),
            ]);
            return true;
        }
        return false;
    }

    /**
     * Get the message type in a human-readable format.
     */
    public function getMessageTypeFormattedAttribute(): string
    {
        return match($this->message_type) {
            'text' => 'Text Message',
            'image' => 'Image',
            'file' => 'File',
            'location' => 'Location',
            'system' => 'System Notification',
            default => ucfirst($this->message_type),
        };
    }

    /**
     * Get the chat type in a human-readable format.
     */
    public function getChatTypeFormattedAttribute(): string
    {
        return match($this->chat_type) {
            'direct' => 'Direct Message',
            'group' => 'Group Chat',
            'room' => 'Room Chat',
            'department' => 'Department Chat',
            'support' => 'Support Chat',
            default => ucfirst(str_replace('_', ' ', $this->chat_type)),
        };
    }

    /**
     * Check if the message has attachments.
     */
    public function hasAttachments(): bool
    {
        return !empty($this->attachments) && is_array($this->attachments);
    }

    /**
     * Get the first attachment URL if available.
     */
    public function getFirstAttachmentUrlAttribute(): ?string
    {
        if (!$this->hasAttachments()) {
            return null;
        }

        $firstAttachment = $this->attachments[0] ?? null;
        if (is_string($firstAttachment)) {
            return asset('storage/' . $firstAttachment);
        }

        return $firstAttachment['url'] ?? null;
    }

    /**
     * Send a new chat message.
     */
    public static function sendMessage(array $data): self
    {
        $message = self::create([
            'sender_id' => $data['sender_id'],
            'sender_type' => $data['sender_type'],
            'receiver_id' => $data['receiver_id'],
            'receiver_type' => $data['receiver_type'],
            'chat_type' => $data['chat_type'] ?? 'direct',
            'message_type' => $data['message_type'] ?? 'text',
            'message' => $data['message'],
            'attachments' => $data['attachments'] ?? null,
            'metadata' => $data['metadata'] ?? [],
        ]);

        // Trigger event for real-time notification
        // event(new NewChatMessage($message));

        return $message;
    }

    /**
     * Send a system notification.
     */
    public static function sendSystemNotification($receiverId, $receiverType, string $message, array $metadata = []): self
    {
        return self::create([
            'sender_id' => null,
            'sender_type' => 'system',
            'receiver_id' => $receiverId,
            'receiver_type' => $receiverType,
            'chat_type' => 'direct',
            'message_type' => 'system',
            'message' => $message,
            'metadata' => array_merge($metadata, ['is_system' => true]),
            'is_delivered' => true,
            'delivered_at' => now(),
        ]);
    }
}