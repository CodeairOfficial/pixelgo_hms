<?php

namespace Tests\Unit\Models;

use App\Models\SupportRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * support_requests (§28): reports are stored locally instead of
 * being posted to the vendor server. This test runs the real
 * migration file against an in-memory table and proves up()
 * creates it, a report round-trips through it, the admin-reports
 * view fields (req_type / status_class / status_text) resolve,
 * and down() drops it again.
 */
class SupportRequestTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['database.default' => 'sqlite']);
        config(['database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
    }

    public function test_migration_creates_table_and_report_round_trips(): void
    {
        $migration = require base_path('database/migrations/2026_11_13_000003_create_support_requests_table.php');

        $this->assertFalse(Schema::hasTable('support_requests'));

        $migration->up();
        $this->assertTrue(Schema::hasTable('support_requests'));

        // Idempotent: a second up() is a no-op, not an error.
        $migration->up();
        $this->assertTrue(Schema::hasTable('support_requests'));

        $report = SupportRequest::create([
            'type' => 'bug',
            'message' => 'Test bug report',
        ]);
        $fresh = $report->fresh();
        $this->assertSame('bug', $fresh->type);
        $this->assertSame('Test bug report', $fresh->message);
        $this->assertSame('pending', $fresh->status);
        $this->assertSame('bug', $fresh->req_type);
        $this->assertSame('warning', $fresh->status_class);
        $this->assertSame('Pending', $fresh->status_text);

        $migration->down();
        $this->assertFalse(Schema::hasTable('support_requests'));
    }

    public function test_resolved_status_maps_to_success_badge(): void
    {
        $migration = require base_path('database/migrations/2026_11_13_000003_create_support_requests_table.php');
        $migration->up();

        $report = SupportRequest::create([
            'type' => 'feature',
            'message' => 'Test feature request',
            'status' => 'resolved',
        ]);
        $fresh = $report->fresh();
        $this->assertSame('feature', $fresh->req_type);
        $this->assertSame('success', $fresh->status_class);
        $this->assertSame('Resolved', $fresh->status_text);

        $migration->down();
    }
}
