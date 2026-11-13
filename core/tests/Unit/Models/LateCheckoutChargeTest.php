<?php

namespace Tests\Unit\Models;

use App\Constants\Status;
use App\Models\Booking;
use App\Models\HotelSetting;
use Carbon\Carbon;
use Tests\TestCase;

/**
 * booking_fare rename (2026-11-14): Booking.php:478 read the renamed-away
 * `booking_fare` column, so Eloquent returned null and the late-checkout
 * charge was always 0. The fix reads `booking_daily_price` instead.
 *
 * Proves the R&D worked example: 3 nights x Rs 2,000
 * (booking_daily_price Rs 6,000), grace 15 min, hourly limit 4 h.
 * No database is touched: hotelSetting() reads the session cache,
 * which the test seeds directly.
 */
class LateCheckoutChargeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // hotelSetting() reads the session cache first; seed it so the
        // charge method never touches the database.
        $setting = new HotelSetting();
        $setting->late_checkout_hourly_limit = 4;
        $setting->default_grace_period_minutes = 15;
        session()->put('hotelSetting', $setting);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function lateBooking(Carbon $now): Booking
    {
        Carbon::setTestNow($now);

        $booking = new Booking();
        $booking->status = Status::BOOKING_ACTIVE;
        $booking->booking_type = 'daily';
        $booking->check_in = '2026-11-11';
        $booking->check_out = '2026-11-14';
        $booking->check_in_time = '11:00:00';
        $booking->check_out_time = '11:00:00';
        $booking->grace_period_minutes = 15;
        $booking->booking_daily_price = 6000;

        return $booking;
    }

    public function test_two_hours_late_charges_hourly_rate(): void
    {
        // Grace ends 11:15; now 13:15 => 120 late minutes => 2 hours.
        $booking = $this->lateBooking(Carbon::parse('2026-11-14 13:15:00'));

        // (6000 / 3 nights) / 24 hours * 2 hours = 166.67
        $this->assertEqualsWithDelta(166.67, $booking->calculateLateCheckoutCharge(), 0.01);
    }

    public function test_six_hours_late_charges_one_full_night(): void
    {
        // Grace ends 11:15; now 17:15 => 360 late minutes => 6 hours > 4 h limit.
        $booking = $this->lateBooking(Carbon::parse('2026-11-14 17:15:00'));

        $this->assertEqualsWithDelta(2000.0, $booking->calculateLateCheckoutCharge(), 0.01);
    }

    public function test_within_grace_period_charges_zero(): void
    {
        $booking = $this->lateBooking(Carbon::parse('2026-11-14 11:10:00'));

        $this->assertSame(0, $booking->calculateLateCheckoutCharge());
    }
}
