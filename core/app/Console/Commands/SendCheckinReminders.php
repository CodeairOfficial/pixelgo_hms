<?php

namespace App\Console\Commands;

use App\Constants\Status;
use App\Jobs\SendNotification;
use App\Models\Booking;
use Illuminate\Console\Command;

// Group 6: no check-in reminder existed anywhere — guests were never
// told their stay starts tomorrow. Runs daily via routes/console.php.
// Only guests with an account (user_id) get one; the in-app row, email
// and push all go through SendNotification ('all' channel — no legacy
// notify() covers this path, so nothing duplicates).
class SendCheckinReminders extends Command
{
    protected $signature = 'notifications:checkin-reminders';

    protected $description = 'Send a check-in reminder to guests whose stay starts tomorrow';

    public function handle(): int
    {
        $tomorrow = now()->addDay()->toDateString();

        $bookings = Booking::where('status', Status::BOOKING_ACTIVE)
            ->whereDate('check_in', $tomorrow)
            ->whereNotNull('user_id')
            ->get(['id', 'user_id', 'booking_number', 'check_in']);

        foreach ($bookings as $booking) {
            SendNotification::notifyGuest($booking->user_id, 'checkin_reminder', [
                'booking_id' => $booking->id,
                'booking_number' => $booking->booking_number,
                'checkin_date' => $booking->check_in,
            ], 'all');
        }

        $this->info("Check-in reminders sent for {$bookings->count()} bookings (check-in {$tomorrow}).");
        return self::SUCCESS;
    }
}
