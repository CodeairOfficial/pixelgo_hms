<?php

namespace Tests\Feature;

use App\Constants\Status;
use App\Models\Booking;
use App\Models\BusinessOutlet;
use App\Models\Owner;
use App\Services\Logging\StructuredLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CatalogBackfillAndLoggingTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_backfill_is_dry_run_by_default_skips_ambiguous_and_is_idempotent(): void
    {
        $ownerSingle = Owner::forceCreate([
            'firstname' => 'Single', 'lastname' => 'O', 'username' => 's_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'parent_id' => 0, 'status' => Status::USER_ACTIVE,
        ]);
        $outletSingle = BusinessOutlet::create([
            'owner_id' => $ownerSingle->id, 'module' => 'hotel', 'name' => 'H1', 'slug' => 'h1-' . uniqid(), 'is_active' => true,
        ]);
        $bSingle = Booking::forceCreate([
            'booking_number' => 'BK-S', 'owner_id' => $ownerSingle->id, 'outlet_id' => null,
            'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(), 'total_room' => 1,
            'booking_daily_price' => 100, 'status' => Status::BOOKING_ACTIVE,
        ]);

        // Ambiguous owner with 2 active hotel outlets
        $ownerMulti = Owner::forceCreate([
            'firstname' => 'Multi', 'lastname' => 'O', 'username' => 'm_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'parent_id' => 0, 'status' => Status::USER_ACTIVE,
        ]);
        BusinessOutlet::create([
            'owner_id' => $ownerMulti->id, 'module' => 'hotel', 'name' => 'M1', 'slug' => 'm1-' . uniqid(), 'is_active' => true,
        ]);
        BusinessOutlet::create([
            'owner_id' => $ownerMulti->id, 'module' => 'hotel', 'name' => 'M2', 'slug' => 'm2-' . uniqid(), 'is_active' => true,
        ]);
        $bMulti = Booking::forceCreate([
            'booking_number' => 'BK-M', 'owner_id' => $ownerMulti->id, 'outlet_id' => null,
            'check_in' => now()->toDateString(), 'check_out' => now()->addDay()->toDateString(), 'total_room' => 1,
            'booking_daily_price' => 100, 'status' => Status::BOOKING_ACTIVE,
        ]);

        // Dry-run by default: does not mutate DB
        Artisan::call('catalog:backfill', ['--json' => true]);
        $this->assertNull($bSingle->fresh()->outlet_id);

        // Execute: updates unambiguous, skips ambiguous
        Artisan::call('catalog:backfill', ['--execute' => true, '--json' => true]);
        $this->assertEquals($outletSingle->id, $bSingle->fresh()->outlet_id);
        $this->assertNull($bMulti->fresh()->outlet_id);

        // Idempotent second run
        Artisan::call('catalog:backfill', ['--execute' => true, '--json' => true]);
        $output = json_decode(Artisan::output(), true);
        $this->assertEquals(0, $output['tables']['bookings']['updated']);
    }

    public function test_structured_logger_redacts_sensitive_fields(): void
    {
        $sanitized = StructuredLogger::sanitize([
            'booking_id' => 42,
            'payment_id' => 'pay_123',
            'password' => 'supersecret',
            'razorpay_signature' => 'sig_abc',
            'nested' => ['api_secret' => 'xyz', 'amount' => 500],
        ]);

        $this->assertEquals(42, $sanitized['booking_id']);
        $this->assertEquals('[REDACTED]', $sanitized['password']);
        $this->assertEquals('[REDACTED]', $sanitized['razorpay_signature']);
        $this->assertEquals('[REDACTED]', $sanitized['nested']['api_secret']);
        $this->assertEquals(500, $sanitized['nested']['amount']);
    }
}
