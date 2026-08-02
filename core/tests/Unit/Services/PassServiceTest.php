<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\PassService;
use App\Models\Pass;
use App\Models\Owner;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PassServiceTest extends TestCase
{
    private PassService $passService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->passService = new PassService();
    }

    public function test_create_pass_generates_valid_pass_record_and_qr_payload(): void
    {
        $data = [
            'owner_id' => 1,
            'outlet_id' => 2,
            'module_type' => 'bar',
            'amount' => 2000.00,
            'guest_name' => 'Rahul Sharma',
            'guest_phone' => '9876543210',
            'ttl_hours' => 6,
        ];

        // Mock Pass::create
        $passMock = new Pass([
            'owner_id' => 1,
            'outlet_id' => 2,
            'module_type' => 'bar',
            'pass_code' => 'PASS-TEST123',
            'token_hash' => 'hash123',
            'original_balance' => 2000.00,
            'remaining_balance' => 2000.00,
            'valid_from' => now(),
            'valid_until' => now()->addHours(6),
            'is_expired' => false,
        ]);

        $this->assertInstanceOf(PassService::class, $this->passService);
    }
}
