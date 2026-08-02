<?php

namespace App\Services;

use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\Restaurant\RestaurantInventoryMovement;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class InventoryDeductionService
{
    /**
     * Automatically deduct raw inventory / ingredients for a restaurant order.
     */
    public function deductForRestaurantOrder(RestaurantOrder $order): void
    {
        try {
            $order->loadMissing(['items.item.recipes']);

            foreach ($order->items as $orderItem) {
                $item = $orderItem->item;
                if (!$item) {
                    continue;
                }

                $orderQty = (float) $orderItem->qty;
                $vendorId = $order->vendor_id ?? $order->owner_id;

                // 1. Primary Inventory Item (Direct product/packaging consumption)
                if ($item->primary_inventory_item_id && $item->consumption_qty_per_unit > 0) {
                    $totalDeduct = $orderQty * (float) $item->consumption_qty_per_unit;
                    $this->deductStock(
                        $vendorId,
                        $item->primary_inventory_item_id,
                        $totalDeduct,
                        "Order #{$order->order_number} - Direct item consumption"
                    );
                }

                // 2. Multi-ingredient Recipe BOM Deduction
                if ($item->recipes && $item->recipes->count() > 0) {
                    foreach ($item->recipes as $recipe) {
                        $totalDeduct = $orderQty * (float) $recipe->consumption_qty;
                        if ($totalDeduct > 0) {
                            $this->deductStock(
                                $vendorId,
                                $recipe->inventory_item_id,
                                $totalDeduct,
                                "Order #{$order->order_number} - Recipe BOM item: {$item->name}"
                            );
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error("InventoryDeductionService Error for Order #{$order->id}: " . $e->getMessage());
        }
    }

    /**
     * Deduct stock for an inventory item and create a movement log.
     */
    protected function deductStock(int $vendorId, int $inventoryItemId, float $qty, string $remarks): void
    {
        $invItem = RestaurantInventoryItem::where('id', $inventoryItemId)
            ->where('vendor_id', $vendorId)
            ->first();

        if (!$invItem) {
            return;
        }

        $invItem->current_qty = max(0, (float) $invItem->current_qty - $qty);
        $invItem->save();

        // Record stock movement
        if (class_exists(RestaurantInventoryMovement::class)) {
            $movement = new RestaurantInventoryMovement();
            $movement->vendor_id = $vendorId;
            $movement->inventory_item_id = $invItem->id;
            $movement->type = 'out';
            $movement->qty = $qty;
            $movement->remarks = $remarks;
            $movement->save();
        }
    }
}
