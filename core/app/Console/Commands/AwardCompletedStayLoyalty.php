<?php

namespace App\Console\Commands;

use App\Constants\Status;
use App\Models\Booking;
use App\Services\LoyaltyService;
use Illuminate\Console\Command;

// A4: earn loyalty on completed stays. Runs daily: every booking that
// reached CHECKOUT with a paid amount and no loyalty_awarded_at stamp
// earns 1 point per Rs 100 (config marketplace.loyalty.earn_per_rupees).
// The stamp makes the award once-only even if the command reruns.
class AwardCompletedStayLoyalty extends Command
{
    protected $signature = 'loyalty:award-completed-stays';

    protected $description = 'Award loyalty points for bookings that completed (checked out) and have not been awarded yet';

    public function handle(LoyaltyService $loyalty)
    {
        $awarded = 0;
        $bookings = Booking::where('status', Status::BOOKING_CHECKOUT)
            ->whereNull('loyalty_awarded_at')
            ->where('paid_amount', '>', 0)
            ->whereNotNull('user_id')
            ->where('user_id', '>', 0)
            ->orderBy('id')
            ->limit(500)
            ->get();

        foreach ($bookings as $booking) {
            try {
                if ($loyalty->awardForCompletedBooking($booking)) {
                    $awarded++;
                }
            } catch (\Throwable $e) {
                $this->warn("Booking #{$booking->id} failed: " . $e->getMessage());
            }
        }

        $this->info("Awarded loyalty for {$awarded} completed bookings.");
        return self::SUCCESS;
    }
}
