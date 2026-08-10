<?php

namespace App\Events;

use App\Models\Guest;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class KycStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Guest $guest;
    public string $action;
    public ?string $oldStatus;
    public ?string $newStatus;
    public array $metadata;

    /**
     * Create a new event instance.
     */
    public function __construct(
        Guest $guest, 
        string $action, 
        ?string $oldStatus = null, 
        ?string $newStatus = null,
        array $metadata = []
    ) {
        $this->guest = $guest;
        $this->action = $action;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus ?? $guest->kyc_status;
        $this->metadata = array_merge([
            'timestamp' => now()->toISOString(),
            'user_id' => auth('api')->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ], $metadata);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Get the owner ID from the guest's bookings
        $ownerId = $this->guest->bookings()->first()?->owner_id;
        
        return [
            new PrivateChannel("kyc.owner.{$ownerId}"),
            new PrivateChannel("kyc.guest.{$this->guest->id}"),
        ];
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'guest_id' => $this->guest->id,
            'guest_name' => $this->guest->name,
            'guest_email' => $this->guest->email,
            'action' => $this->action,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'kyc_data' => [
                'id_proof_type' => $this->guest->id_proof_type,
                'id_proof_type_display' => $this->guest->id_proof_type_display,
                'has_front_image' => !empty($this->guest->id_proof_front_image),
                'has_back_image' => !empty($this->guest->id_proof_back_image),
                'scanned_at' => $this->guest->id_proof_scanned_at?->toISOString(),
            ],
            'metadata' => $this->metadata,
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'kyc.status.changed';
    }

    /**
     * Determine if this event should broadcast.
     */
    public function shouldBroadcast(): bool
    {
        return config('broadcasting.default') !== 'null';
    }
}