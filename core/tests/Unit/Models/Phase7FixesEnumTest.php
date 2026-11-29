<?php

namespace Tests\Unit\Models;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Phase 7 fixes: restaurant_orders.status must store 'hold' and 'void'
 * (both RestaurantOrderControllers validate and assign them) and
 * Runs the real migration file against the local MySQL database and
 * restores the original enum in a finally block, so the table is left
 * exactly as found; it asserts on the enum definition only and inserts
 * no rows. There is no sqlite variant: this VM has no pdo_sqlite
 * driver, and sqlite cannot express MySQL enums. Row-level storage is
 * proven by the live API run, not here.
 *
 * NOTE: laundry_orders.status was checked too and is NOT fixed here:
 * its enum lists capitalised values while the Housekeeping controllers
 * validate lowercase ones, but no code writes to that table — the
 * LaundryOrder model maps to hk_laundry_orders, whose status is a
 * plain varchar, so lowercase values already store. The enum table
 * is orphaned; no migration for it.
 */
class Phase7FixesEnumTest extends TestCase
{
    private function enumType(string $table): string
    {
        return DB::selectOne("SHOW COLUMNS FROM `{$table}` LIKE 'status'")->Type;
    }

    public function test_restaurant_order_enum_adds_hold_and_void_and_restores(): void
    {
        $migration = require base_path('database/migrations/2026_11_17_000012_add_hold_void_to_restaurant_orders_status.php');
        try {
            $migration->up();
            $type = $this->enumType('restaurant_orders');
            $this->assertStringContainsString("'hold'", $type);
            $this->assertStringContainsString("'void'", $type);
            foreach (['open', 'in_kitchen', 'served', 'billed', 'paid'] as $value) {
                $this->assertStringContainsString("'{$value}'", $type);
            }
        } finally {
            $migration->down();
        }
        $this->assertSame(
            "enum('open','in_kitchen','served','billed','paid')",
            $this->enumType('restaurant_orders')
        );
    }

    public function test_enum_migrations_are_idempotent(): void
    {
        foreach ([
            'database/migrations/2026_11_17_000012_add_hold_void_to_restaurant_orders_status.php',
        ] as $file) {
            $migration = require base_path($file);
            try {
                $migration->up();
                $migration->up();
            } finally {
                $migration->down();
                $migration->down();
            }
        }

        $this->assertSame(
            "enum('open','in_kitchen','served','billed','paid')",
            $this->enumType('restaurant_orders')
        );
    }
}
