<?php

namespace Tests\Feature;

use App\Constants\Status;
use App\Models\Booking;
use App\Models\BusinessOutlet;
use App\Models\Owner;
use App\Models\PaymentLog;
use App\Models\ResortBooking;
use App\Services\Reporting\OperationsDashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OperationsDashboardAndReportingTest extends TestCase
{
    use RefreshDatabase;

    public function test_revenue_reporting_excludes_cancelled_subtracts_refunds_and_isolates_tenants(): void
    {
        $ownerA = Owner::forceCreate([
            'firstname' => 'Owner', 'lastname' => 'A', 'username' => 'oa_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'parent_id' => 0, 'status' => Status::USER_ACTIVE,
        ]);
        $ownerB = Owner::forceCreate([
            'firstname' => 'Owner', 'lastname' => 'B', 'username' => 'ob_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'parent_id' => 0, 'status' => Status::USER_ACTIVE,
        ]);

        // Active booking with 1000 received and 200 refunded -> net 800
        $b1 = Booking::forceCreate([
            'booking_number' => 'BK-1', 'owner_id' => $ownerA->id,
            'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(), 'total_room' => 1,
            'booking_daily_price' => 1000, 'paid_amount' => 800, 'status' => Status::BOOKING_ACTIVE,
        ]);
        PaymentLog::forceCreate([
            'booking_id' => $b1->id, 'owner_id' => $ownerA->id, 'amount' => 1000, 'type' => 'RECEIVED', 'status' => 'completed',
        ]);
        PaymentLog::forceCreate([
            'booking_id' => $b1->id, 'owner_id' => $ownerA->id, 'amount' => 200, 'type' => 'REFUNDED', 'status' => 'completed',
        ]);

        // Cancelled booking must not count toward received revenue
        $b2 = Booking::forceCreate([
            'booking_number' => 'BK-2', 'owner_id' => $ownerA->id,
            'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(), 'total_room' => 1,
            'booking_daily_price' => 500, 'paid_amount' => 500, 'status' => Status::BOOKING_CANCELED,
        ]);
        PaymentLog::forceCreate([
            'booking_id' => $b2->id, 'owner_id' => $ownerA->id, 'amount' => 500, 'type' => 'RECEIVED', 'status' => 'completed',
        ]);

        // Resort partial payment (300 of 1500)
        ResortBooking::forceCreate([
            'booking_number' => 'RB-1', 'owner_id' => $ownerA->id, 'total_amount' => 1500, 'paid_amount' => 300, 'payment_status' => 'partial', 'status' => ResortBooking::CONFIRMED,
        ]);

        // Owner B booking must be isolated
        $bB = Booking::forceCreate([
            'booking_number' => 'BK-B', 'owner_id' => $ownerB->id,
            'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(), 'total_room' => 1,
            'booking_daily_price' => 9999, 'paid_amount' => 9999, 'status' => Status::BOOKING_ACTIVE,
        ]);
        PaymentLog::forceCreate([
            'booking_id' => $bB->id, 'owner_id' => $ownerB->id, 'amount' => 9999, 'type' => 'RECEIVED', 'status' => 'completed',
        ]);

        $summary = app(OperationsDashboardService::class)->getNetRevenueSummary($ownerA->id);

        $this->assertEquals(800.00, $summary['hotel']);
        $this->assertEquals(300.00, $summary['resort']);
        $this->assertEquals(1100.00, $summary['net_revenue']);
    }

    public function test_public_resort_discovery_does_not_leak_private_owner_data(): void
    {
        $owner = Owner::forceCreate([
            'firstname' => 'Private', 'lastname' => 'Owner', 'username' => 'priv_' . uniqid(),
            'email' => 'secret_owner@example.com', 'password' => Hash::make('pass'), 'parent_id' => 0, 'status' => Status::USER_ACTIVE,
        ]);
        BusinessOutlet::create([
            'owner_id' => $owner->id,
            'module' => 'resort',
            'name' => 'Palm Resort',
            'slug' => 'palm-resort-' . uniqid(),
            'is_active' => true,
        ]);

        $res = $this->getJson("/api/resorts/{$owner->id}");
        $res->assertStatus(200);
        $content = $res->getContent();
        $this->assertStringContainsString('Palm Resort', $content);
        $this->assertStringNotContainsString('secret_owner@example.com', $content);
    }
}
