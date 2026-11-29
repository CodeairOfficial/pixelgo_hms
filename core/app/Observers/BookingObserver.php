<?php

namespace App\Observers;

use App\Constants\Status;
use App\Models\Booking;
use App\Services\ChannelManager\ChannelManagerSyncService;

/**
 * Phase 8 (A5): a marketplace booking changes inventory, so the
 * channel manager sync runs on create and on cancel. The sync never
 * throws — syncForBooking catches everything — so a channel failure
 * can never fail a booking or a cancellation.
 */
class BookingObserver
{
    public function created(Booking $booking): void
    {
        app(ChannelManagerSyncService::class)->syncForBooking($booking, 'booking.created');
    }

    public function updated(Booking $booking): void
    {
        if ($booking->wasChanged('status') && (int) $booking->status === Status::BOOKING_CANCELED) {
            app(ChannelManagerSyncService::class)->syncForBooking($booking, 'booking.cancelled');
        }
    }
}
