<?php

namespace App\Services;

use App\Constants\Status;
use App\Models\Booking;
use App\Models\Owner;
use Illuminate\Support\Facades\Schema;

/**
 * C12 — daily outstanding-payment reminders.
 *
 * Once a day the desk gets one in-app reminder per owner listing every
 * booking with money still due (active stays and checked-out stays
 * alike). Guest-side SMS/WhatsApp reminders are deliberately NOT sent
 * from here: no SMS provider or guest-messaging consent decision exists
 * for this flow, so the reminder stays inside the owner's own app until
 * the user decides otherwise.
 */
class OutstandingReminderService
{
    public static function run(): array
    {
        $owners = Owner::where('status', 1)->pluck('id');
        $notifier = app(NotificationService::class);
        $summary = [];

        foreach ($owners as $ownerId) {
            $outstanding = Booking::where('owner_id', $ownerId)
                ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT])
                ->get()
                ->filter(fn (Booking $b) => $b->due_amount > (float) config('pixelgo_competitor.reminders.min_outstanding_inr', 1))
                ->values();

            if ($outstanding->isEmpty()) {
                continue;
            }

            $total = round((float) $outstanding->sum(fn (Booking $b) => $b->due_amount), 2);
            $lines = $outstanding->map(function (Booking $b) {
                $rooms = $b->roomNumbersText();
                return $b->booking_number . ($rooms !== '' ? ' (Room ' . $rooms . ')' : '')
                    . ' — due ' . showAmount($b->due_amount);
            })->implode("\n");

            $notifier->notifyManagement(
                $ownerId,
                'Outstanding payments: ' . showAmount($total) . ' across ' . $outstanding->count() . ' bookings',
                "The following bookings still have money due:\n" . $lines
            );

            $summary[] = [
                'owner_id' => $ownerId,
                'bookings' => $outstanding->count(),
                'total_due' => $total,
            ];
        }

        return $summary;
    }
}
