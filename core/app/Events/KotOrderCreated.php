<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class KotOrderCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $orderId;
    public $tableNumber;
    public $items;
    public $outletId;
    public $createdAt;

    /**
     * Create a new event instance.
     */
    public function __construct(int $orderId, string $tableNumber, array $items, int $outletId)
    {
        $this->orderId = $orderId;
        $this->tableNumber = $tableNumber;
        $this->items = $items;
        $this->outletId = $outletId;
        $this->createdAt = now()->toDateTimeString();
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('kitchen-outlet.' . $this->outletId),
        ];
    }

    /**
     * Event name for WebSockets / KDS listener.
     */
    public function broadcastAs(): string
    {
        return 'kot.created';
    }
}
