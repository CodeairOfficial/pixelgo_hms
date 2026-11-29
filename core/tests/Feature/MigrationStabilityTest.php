<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MigrationStabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_and_launch_hardening_tables_and_columns_exist(): void
    {
        $this->assertTrue(Schema::hasTable('roles'));
        $this->assertTrue(Schema::hasTable('personal_access_tokens'));
        $this->assertTrue(Schema::hasTable('razorpay_webhook_events'));
        $this->assertTrue(Schema::hasTable('razorpay_payment_orders'));
        $this->assertTrue(Schema::hasTable('restaurant_table_reservations'));
        $this->assertTrue(Schema::hasColumn('resort_bookings', 'expires_at'));
        $this->assertTrue(Schema::hasColumn('bookings', 'expires_at'));
    }
}
