<?php

namespace App\Console\Commands;

use App\Constants\Status;
use App\Models\Booking;
use App\Models\BookedRoom;
use Illuminate\Console\Command;

class FixBookingStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:fix-status {booking_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix booking status for checked-out rooms that still show as active';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $bookingId = $this->argument('booking_id');

        if ($bookingId) {
            // Fix specific booking
            $booking = Booking::find($bookingId);
            if (!$booking) {
                $this->error("Booking with ID {$bookingId} not found.");
                return 1;
            }
            
            $this->fixBooking($booking);
        } else {
            // Fix all bookings that have checked-out rooms but still show as active
            $this->info('Searching for bookings with status inconsistencies...');
            
            $problematicBookings = Booking::where('status', Status::BOOKING_ACTIVE)
                ->whereHas('bookedRooms', function($query) {
                    $query->where('status', Status::ROOM_CHECKOUT);
                })
                ->get();

            if ($problematicBookings->isEmpty()) {
                $this->info('No problematic bookings found.');
                return 0;
            }

            $this->info("Found {$problematicBookings->count()} booking(s) with status inconsistencies.");
            
            foreach ($problematicBookings as $booking) {
                $this->fixBooking($booking);
            }
        }

        $this->info('Booking status fix completed successfully.');
        return 0;
    }

    private function fixBooking(Booking $booking)
    {
        $this->info("Processing Booking ID: {$booking->id} (Number: {$booking->booking_number})");
        $this->info("  Current booking status: {$booking->status}");
        
        // Get detailed room information
        $bookedRooms = $booking->bookedRooms;
        $totalRooms = $bookedRooms->count();
        $checkedOutRooms = $bookedRooms->where('status', Status::ROOM_CHECKOUT)->count();
        $activeRooms = $bookedRooms->where('status', Status::ROOM_ACTIVE)->count();
        
        $this->info("  Total rooms: {$totalRooms}");
        $this->info("  Active rooms: {$activeRooms}");
        $this->info("  Checked-out rooms: {$checkedOutRooms}");
        
        // Show individual room statuses
        foreach ($bookedRooms as $bookedRoom) {
            $statusText = $bookedRoom->status == Status::ROOM_ACTIVE ? 'ACTIVE' : 
                         ($bookedRoom->status == Status::ROOM_CHECKOUT ? 'CHECKOUT' : 'OTHER');
            $this->info("    Room {$bookedRoom->room->room_number}: Status {$bookedRoom->status} ({$statusText})");
        }
        
        // Check if booking is past checkout date but rooms are still active
        $now = now();
        $checkoutDate = \Carbon\Carbon::parse($booking->check_out);
        $isPastCheckout = $now->gt($checkoutDate);
        
        if ($isPastCheckout && $activeRooms > 0) {
            $this->info("  ⚠ Booking is past checkout date ({$checkoutDate}) but has {$activeRooms} active room(s)");
            
            if ($this->confirm("Do you want to mark all active rooms as checked out?")) {
                foreach ($bookedRooms->where('status', Status::ROOM_ACTIVE) as $bookedRoom) {
                    $bookedRoom->status = Status::ROOM_CHECKOUT;
                    $bookedRoom->save();
                    $this->info("    ✓ Updated room {$bookedRoom->room->room_number} to CHECKOUT status");
                }
                
                // Update booking status
                $booking->status = Status::BOOKING_CHECKOUT;
                $booking->save();
                $this->info("  ✓ Updated booking status to CHECKOUT");
            }
        } elseif ($checkedOutRooms > 0 && $checkedOutRooms == $totalRooms) {
            // All rooms are checked out, update booking status
            if ($booking->status != Status::BOOKING_CHECKOUT) {
                $oldStatus = $booking->status;
                $booking->status = Status::BOOKING_CHECKOUT;
                $booking->save();
                $this->info("  ✓ Updated booking status from {$oldStatus} to " . Status::BOOKING_CHECKOUT);
            } else {
                $this->info("  ✓ Booking status is already correct (CHECKOUT)");
            }
        } elseif ($checkedOutRooms > 0) {
            $this->info("  ⚠ Partial checkout: {$checkedOutRooms}/{$totalRooms} rooms checked out");
        } else {
            $this->info("  ℹ No rooms checked out yet");
        }
    }
}