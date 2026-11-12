<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KycResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'address' => $this->address,
            'id_proof' => [
                'type' => $this->id_proof_type,
                'type_display' => $this->id_proof_type_display,
                'number' => $this->id_proof_number,
                'front_image' => $this->id_proof_front_image_url,
                'back_image' => $this->id_proof_back_image_url,
                'scanned_at' => $this->id_proof_scanned_at?->format('Y-m-d H:i:s'),
            ],
            'kyc_status' => $this->kyc_status,
            // Group 10 (K5): the vendor's verification decision
            // (pending/verified/rejected/expired). kyc_status above is
            // the legacy document-completeness string ('Complete' /
            // 'Incomplete') — kept for the admin stats that count on it.
            'kyc_verification_status' => $this->kyc_verification_status,
            'kyc_verified_at' => $this->kyc_verified_at?->format('Y-m-d H:i:s'),
            'kyc_rejection_reason' => $this->kyc_rejection_reason,
            'has_id_proof' => $this->hasIdProof(),
            'bookings' => [
                'total_count' => $this->bookings->count(),
                'last_booking' => $this->when($this->bookings->isNotEmpty(), function() {
                    $lastBooking = $this->bookings->first();
                    return [
                        'id' => $lastBooking->id,
                        'booking_number' => $lastBooking->booking_number,
                        'check_in' => $lastBooking->check_in,
                        'check_out' => $lastBooking->check_out,
                        'status' => $lastBooking->status,
                        'created_at' => $lastBooking->created_at->format('Y-m-d H:i:s'),
                    ];
                }),
                'recent_bookings' => $this->when($request->include_bookings, function() {
                    return $this->bookings->take(5)->map(function($booking) {
                        return [
                            'id' => $booking->id,
                            'booking_number' => $booking->booking_number,
                            'check_in' => $booking->check_in,
                            'check_out' => $booking->check_out,
                            'status' => $booking->status,
                            'total_amount' => $booking->total_amount,
                            'created_at' => $booking->created_at->format('Y-m-d H:i:s'),
                            'rooms' => $booking->bookedRooms->map(function($bookedRoom) {
                                return [
                                    'room_number' => $bookedRoom->room->room_number,
                                    'room_type' => $bookedRoom->roomType->name,
                                    'status' => $bookedRoom->status,
                                ];
                            }),
                        ];
                    });
                }),
            ],
            'timestamps' => [
                'created_at' => $this->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            ],
        ];
    }
}