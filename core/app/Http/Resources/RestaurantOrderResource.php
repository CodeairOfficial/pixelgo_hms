<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantOrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'table' => $this->whenLoaded('table', function () {
                return $this->table ? [
                    'id' => $this->table->id,
                    'name' => $this->table->name,
                ] : null;
            }),
            'guest' => $this->whenLoaded('guest', function () {
                return $this->guest ? [
                    'id' => $this->guest->id,
                    'name' => $this->guest->firstname . ' ' . $this->guest->lastname,
                ] : null;
            }),
            'status' => $this->status,
            'status_label' => $this->getStatusLabel($this->status),
            'total_amount' => $this->total_amount,
            'payment_status' => $this->payment_status,
            'items' => RestaurantOrderItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }

    private function getStatusLabel($status)
    {
        switch ($status) {
            case 0: return 'Pending';
            case 1: return 'Cooking';
            case 2: return 'Ready';
            case 3: return 'Served';
            case 9: return 'Cancelled';
            default: return 'Unknown';
        }
    }
}
