<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\Api\User\ReviewController;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Owner;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Tests\TestCase;

class ReviewControllerTest extends TestCase
{
    private function makeSetup(int $suffix, string $checkOut): array
    {
        // Idempotent: an interrupted earlier run may have left rows.
        foreach (Owner::where('email', 'rev_owner_' . $suffix . '@test.local')->get() as $o) {
            Hotel::where('owner_id', $o->id)->delete();
            $o->delete();
        }
        User::where('email', 'rev_guest_' . $suffix . '@test.local')->delete();

        $owner = new Owner();
        $owner->forceFill([
            'username' => 'rev_owner_' . $suffix, 'email' => 'rev_owner_' . $suffix . '@test.local',
            'password' => bcrypt('test'), 'parent_id' => 0, 'role_id' => 8, 'status' => 1,
        ]);
        $owner->save();

        $hotel = new Hotel();
        $hotel->forceFill([
            'owner_id' => $owner->id, 'name' => 'Review Test Hotel ' . $suffix,
            'business_type' => 'hotel', 'status' => 1,
        ]);
        $hotel->save();

        $guest = new User();
        $guest->forceFill([
            'firstname' => 'Rev', 'lastname' => 'Guest',
            'email' => 'rev_guest_' . $suffix . '@test.local', 'username' => 'rev_guest_' . $suffix,
            'password' => bcrypt('test'), 'status' => 1, 'ev' => 1, 'sv' => 1, 'profile_complete' => 1,
        ]);
        $guest->save();

        $booking = new Booking();
        $booking->forceFill([
            'owner_id' => $owner->id, 'user_id' => $guest->id, 'hotel_id' => $hotel->id,
            'booking_number' => 'REV-' . $suffix, 'booking_daily_price' => 1000.0,
            'paid_amount' => 0.0, 'waived_off_amount' => 0.0, 'status' => 1,
            'check_in' => now()->subDays(4)->toDateString(),
            'check_out' => $checkOut,
        ]);
        $booking->save();

        return [$owner, $hotel, $guest, $booking];
    }

    private function dropSetup(array $setup): void
    {
        [$owner, $hotel, $guest, $booking] = $setup;
        Review::where('booking_id', $booking->id)->delete();
        $booking->delete();
        $hotel->delete();
        $guest->delete();
        $owner->delete();
    }

    public function test_review_after_past_checkout_succeeds(): void
    {
        // The completed-stay query used to reference a 'checkout'
        // column that does not exist (bookings has check_out), so any
        // review submission 500d with SQLSTATE 42S22.
        $setup = $this->makeSetup(9101, now()->subDay()->toDateString());
        [$owner, $hotel, $guest, $booking] = $setup;
        try {
            $this->actingAs($guest, 'sanctum');
            $request = Request::create('/api/v1/user/hotels/' . $hotel->id . '/review', 'POST', [
                'rating' => 5, 'comment' => 'Great stay', 'booking_id' => $booking->id,
            ]);
            $response = (new ReviewController())->store($request, $hotel->id);
            $this->assertEquals(200, $response->getStatusCode());
            // The app answers errors with HTTP 200 and status=error in
            // the body (responseError's third arg is data, not a code),
            // so success is read from the body here.
            $body = json_decode($response->getContent(), true);
            $this->assertEquals('success', $body['status']);
            $review = Review::where('booking_id', $booking->id)->first();
            $this->assertNotNull($review);
            $this->assertEquals(5, $review->rating);
            $this->assertEquals('pending', $review->status);
        } finally {
            $this->dropSetup($setup);
        }
    }

    public function test_review_before_checkout_is_refused(): void
    {
        // Active booking, check-out still in the future: no completed
        // stay, so the review is refused, not created.
        $setup = $this->makeSetup(9102, now()->addDay()->toDateString());
        [$owner, $hotel, $guest, $booking] = $setup;
        try {
            $this->actingAs($guest, 'sanctum');
            $request = Request::create('/api/v1/user/hotels/' . $hotel->id . '/review', 'POST', [
                'rating' => 5, 'comment' => 'Too early', 'booking_id' => $booking->id,
            ]);
            $response = (new ReviewController())->store($request, $hotel->id);
            // Refusals also come back HTTP 200 with status=error in
            // the body (see the success test note); no review is made.
            $this->assertEquals(200, $response->getStatusCode());
            $body = json_decode($response->getContent(), true);
            $this->assertEquals('error', $body['status']);
            $this->assertStringContainsString('not a completed stay', json_encode($body['message']));
            $this->assertNull(Review::where('booking_id', $booking->id)->first());
        } finally {
            $this->dropSetup($setup);
        }
    }
}
