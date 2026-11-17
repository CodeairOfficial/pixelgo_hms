<?php

namespace Tests\Unit\Models;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Phase 7 fixes: restaurant_orders.status must store 'hold' and 'void'
 * (both RestaurantOrderControllers validate and assign them) and
 * laundry_orders.status must store the lowercase values the
 * Housekeeping controllers validate. Runs the real migration files
 * against the local MySQL database and restores the original enums in
 * a finally block, so the tables are left exactly as found; it asserts
 * on the enum definition only and inserts no rows. There is no sqlite
 * variant: this VM has no pdo_sqlite driver, and sqlite cannot express
 * MySQL enums. Row-level storage is proven by the live API run, not here.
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

    public function test_laundry_order_enum_adds_lowercase_values_and_restores(): void
    {
        $migration = require base_path('database/migrations/2026_11_17_000013_add_lowercase_values_to_laundry_orders_status.php');
        try {
            $migration->up();
            $type = $this->enumType('laundry_orders');
            foreach (['pending', 'processing', 'completed', 'delivered'] as $value) {
                $this->assertStringContainsString("'{$value}'", $type);
            }
            foreach (['Pending', 'Processing', 'Ready', 'Delivered'] as $value) {
                $this->assertStringContainsString("'{$value}'", $type);
            }
        } finally {
            $migration->down();
        }
        $this->assertSame(
            "enum('Pending','Processing','Ready','Delivered')",
            $this->enumType('laundry_orders')
        );
    }

    public function test_enum_migrations_are_idempotent(): void
    {
        foreach ([
            'database/migrations/2026_11_17_000012_add_hold_void_to_restaurant_orders_status.php',
            'database/migrations/2026_11_17_000013_add_lowercase_values_to_laundry_orders_status.php',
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
        $this->assertSame(
            "enum('Pending','Processing','Ready','Delivered')",
            $this->enumType('laundry_orders')
        );
    }
}
