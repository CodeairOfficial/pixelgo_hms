<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Backfill outlet_id on restaurant tables.
 *
 * The 2026_04_22_203010 migration added outlet_id columns to 18 restaurant
 * tables but left them nullable and never populated. That means once the
 * CurrentOwner trait auto-applies outlet scoping (post-L0/L2), every legacy
 * row gets filtered out because outlet_id IS NULL.
 *
 * This migration sets outlet_id on legacy rows to the owner's restaurant
 * outlet (falling back to any active outlet), preserving visibility into
 * existing orders/items/payments/etc. once controllers start using
 * Model::currentOwner().
 *
 * Foreign keys are NOT added here — restaurant_orders/items have both
 * owner_id and vendor_id which we don't want to lock down further yet.
 * FK enforcement can come in a later migration once data is verified.
 */
return new class extends Migration
{
    private array $tables = [
        'restaurant_categories',
        'restaurant_groups',
        'restaurant_items',
        'restaurant_item_variants',
        'restaurant_inventory_items',
        'restaurant_inventory_movements',
        'restaurant_areas',
        'restaurant_tables',
        'restaurant_orders',
        'restaurant_order_items',
        'restaurant_returns',
        'restaurant_damages',
        'restaurant_waste_logs',
        'restaurant_order_payments',
        'restaurant_purchases',
        'restaurant_purchase_items',
        'restaurant_suppliers',
        'booking_restaurant_charges',
    ];

    public function up(): void
    {
        if (!Schema::hasTable('business_outlets')) {
            return;
        }

        foreach ($this->tables as $tableName) {
            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'outlet_id')) {
                continue;
            }

            $this->backfillOutletId($tableName);

            // Add composite index for the (owner_id, outlet_id) lookup
            // pattern that CurrentOwner trait now generates. Skip silently
            // if it already exists or the column shape doesn't match.
            try {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (Schema::hasColumn($tableName, 'owner_id')) {
                        $table->index(['owner_id', 'outlet_id'], $this->indexName($tableName, 'owner_outlet'));
                    }
                });
            } catch (\Throwable $e) {
                // ignore — index may already exist
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            try {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $table->dropIndex($this->indexName($tableName, 'owner_outlet'));
                });
            } catch (\Throwable $e) {
                // ignore
            }
        }
        // outlet_id values are NOT cleared — that would be destructive and
        // the original add-column migration owns the column itself.
    }

    /**
     * For each owner with NULL outlet_id rows, find their restaurant outlet
     * (or any active outlet as fallback) and set outlet_id on those rows.
     *
     * Handles both owner_id and vendor_id columns since some restaurant
     * tables (restaurant_orders, restaurant_items) carry both.
     */
    private function backfillOutletId(string $tableName): void
    {
        $hasOwnerId  = Schema::hasColumn($tableName, 'owner_id');
        $hasVendorId = Schema::hasColumn($tableName, 'vendor_id');

        if (!$hasOwnerId && !$hasVendorId) {
            return;
        }

        // Collect distinct (vendor) ids whose rows still need backfill.
        // Prefer owner_id; fall back to vendor_id only if owner_id is absent.
        $idColumn = $hasOwnerId ? 'owner_id' : 'vendor_id';

        $vendorIds = DB::table($tableName)
            ->whereNull('outlet_id')
            ->whereNotNull($idColumn)
            ->distinct()
            ->pluck($idColumn);

        foreach ($vendorIds as $vendorId) {
            // Try restaurant module first, then any active outlet.
            $outletId = DB::table('business_outlets')
                ->where('owner_id', $vendorId)
                ->where('is_active', 1)
                ->where('module', 'restaurant')
                ->orderByDesc('is_default')
                ->orderBy('id')
                ->value('id');

            if (!$outletId) {
                $outletId = DB::table('business_outlets')
                    ->where('owner_id', $vendorId)
                    ->where('is_active', 1)
                    ->orderByDesc('is_default')
                    ->orderBy('id')
                    ->value('id');
            }

            if (!$outletId) {
                continue;
            }

            DB::table($tableName)
                ->where($idColumn, $vendorId)
                ->whereNull('outlet_id')
                ->update(['outlet_id' => $outletId]);
        }
    }

    private function indexName(string $table, string $suffix): string
    {
        // MySQL index names are capped at 64 characters.
        $name = $table . '_' . $suffix . '_idx';
        return strlen($name) > 64 ? substr($name, 0, 64) : $name;
    }
};
