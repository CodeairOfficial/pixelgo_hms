<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\Booking;
use App\Models\BusinessOutlet;
use App\Models\ChannelSyncLog;
use App\Models\CommissionOverride;
use App\Models\Hotel;
use App\Models\HotelSetting;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use App\Services\PayoutScheduleService;
use App\Services\RazorpayVerifyService;
use App\Services\VendorOnboardingService;
use Carbon\Carbon;

/**
 * Phase 8 (A5): commission overrides, payout schedule, channel sync
 * logging, and onboarding approval provisioning.
 *
 * Fixtures use owner ids 99981-99984 plus one throwaway owner row by
 * email; tearDown deletes every fixture row so no test data survives.
 */
class Phase8VendorGrowthTest extends TestCase
{
    private const OWNER_VENDOR = 99981;
    private const OWNER_PLAIN = 99982;
    private const OWNER_PAYOUT = 99983;
    private const OWNER_SYNC = 99984;

    protected function tearDown(): void
    {
        RazorpayTransfer::whereIn('owner_id', [self::OWNER_VENDOR, self::OWNER_PAYOUT, self::OWNER_SYNC])->delete();
        CommissionOverride::whereIn('owner_id', [self::OWNER_VENDOR, self::OWNER_PLAIN])->delete();
        ChannelSyncLog::where('owner_id', self::OWNER_SYNC)->delete();
        Booking::where('owner_id', self::OWNER_SYNC)->delete();
        $onboarded = Owner::where('email', 'phase8-onboard@example.com')->first();
        if ($onboarded) {
            BusinessOutlet::where('owner_id', $onboarded->id)->delete();
            Hotel::where('owner_id', $onboarded->id)->delete();
            HotelSetting::where('owner_id', $onboarded->id)->delete();
            $onboarded->delete();
        }
        parent::tearDown();
    }

    public function test_commission_for_uses_vendor_override(): void
    {
        CommissionOverride::create([
            'owner_id' => self::OWNER_VENDOR,
            'outlet_id' => null,
            'commission_type' => 'percentage',
            'commission_value' => 5,
            'is_active' => true,
        ]);

        [$fee, $vendorAmount] = RazorpayVerifyService::commissionFor(1000.0, self::OWNER_VENDOR);

        $this->assertSame(50.0, $fee);
        $this->assertSame(950.0, $vendorAmount);
    }

    public function test_commission_for_outlet_override_beats_vendor_override(): void
    {
        CommissionOverride::create([
            'owner_id' => self::OWNER_VENDOR,
            'outlet_id' => null,
            'commission_type' => 'percentage',
            'commission_value' => 5,
            'is_active' => true,
        ]);
        CommissionOverride::create([
            'owner_id' => self::OWNER_VENDOR,
            'outlet_id' => 999801,
            'commission_type' => 'fixed',
            'commission_value' => 25,
            'is_active' => true,
        ]);

        [$fee, $vendorAmount] = RazorpayVerifyService::commissionFor(1000.0, self::OWNER_VENDOR, 999801);

        $this->assertSame(25.0, $fee);
        $this->assertSame(975.0, $vendorAmount);
    }

    public function test_commission_for_falls_back_to_global_without_override(): void
    {
        [$fee, $vendorAmount] = RazorpayVerifyService::commissionFor(1000.0, self::OWNER_PLAIN);

        $this->assertSame(100.0, $fee);
        $this->assertSame(900.0, $vendorAmount);
    }

    public function test_payout_schedule_buckets_transfers_by_week(): void
    {
        $thisWeek = Carbon::now()->startOfWeek(Carbon::MONDAY)->addDay();
        RazorpayTransfer::create([
            'payment_log_id' => 0, 'booking_id' => 999831, 'owner_id' => self::OWNER_PAYOUT,
            'amount' => 900, 'platform_fee_retained' => 100, 'status' => 'processed',
            'created_at' => $thisWeek, 'updated_at' => $thisWeek,
        ]);
        RazorpayTransfer::create([
            'payment_log_id' => 0, 'booking_id' => 999832, 'owner_id' => self::OWNER_PAYOUT,
            'amount' => 450, 'platform_fee_retained' => 50, 'status' => 'pending',
            'created_at' => $thisWeek, 'updated_at' => $thisWeek,
        ]);

        $schedule = PayoutScheduleService::forOwner(self::OWNER_PAYOUT);

        $this->assertSame('weekly', $schedule['frequency']);
        $this->assertSame('Monday', $schedule['payout_day']);
        $this->assertSame(1350.0, $schedule['upcoming_amount']);
        $this->assertSame(1350.0, $schedule['totals']['gross']);
        $this->assertSame(150.0, $schedule['totals']['platform_fee']);
        $this->assertSame(Carbon::parse($schedule['next_payout_date'])->dayOfWeek, Carbon::MONDAY);
    }

    public function test_booking_create_logs_skipped_ical_sync_when_no_provider(): void
    {
        $hotel = Hotel::where('status', 1)->first();
        $this->assertNotNull($hotel, 'need one active hotel in the local DB for the sync test');

        $booking = new Booking();
        $booking->owner_id = (int) $hotel->owner_id;
        $booking->hotel_id = $hotel->id;
        $booking->user_id = 0;
        $booking->booking_number = 'P8TEST-' . time();
        $booking->check_in = Carbon::now()->addWeek()->toDateString();
        $booking->check_out = Carbon::now()->addWeek()->addDays(2)->toDateString();
        $booking->total_adult = 1;
        $booking->status = 1;
        $booking->save();
        try {
            // Observer fires on create; no explicit re-run is needed.
            // Scope the assertion to this booking so other phases' rows
            // cannot make it pass or fail.
            $log = ChannelSyncLog::where('booking_id', $booking->id)
                ->where('event', 'booking.created')
                ->first();

            $this->assertNotNull($log, 'booking create must log a channel sync attempt');
            $this->assertSame('skipped_ical', $log->status);
        } finally {
            ChannelSyncLog::where('booking_id', $booking->id)->delete();
            $booking->delete();
        }
    }

    public function test_onboarding_approve_provisions_hotel_and_outlet(): void
    {
        $owner = new Owner();
        $owner->firstname = 'Phase8';
        $owner->lastname = 'Vendor';
        $owner->email = 'phase8-onboard@example.com';
        $owner->mobile = '9998887771';
        $owner->business_modes = ['hotel'];
        $owner->status = 2;
        $owner->save();

        $setting = new HotelSetting();
        $setting->owner_id = $owner->id;
        $setting->name = 'Phase8 Test Hotel';
        $setting->country_id = \App\Models\Country::first()?->id ?? 0;
        $setting->city_id = 0;
        $setting->location_id = 0;
        $setting->save();

        $result = VendorOnboardingService::approve($owner->fresh());

        $this->assertNotEmpty($result['password']);
        $this->assertSame(1, (int) $owner->fresh()->status);
        $this->assertSame('Phase8 Test Hotel', $result['hotel']->name);
        $this->assertSame($result['hotel']->id, (int) $result['outlet']->hotel_id);
        $this->assertSame(1, (int) $result['outlet']->is_active);
        $this->assertSame('hotel', $result['outlet']->module);
    }
}
