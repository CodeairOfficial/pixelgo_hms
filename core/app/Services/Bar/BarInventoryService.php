<?php

namespace App\Services\Bar;

use App\Models\BarItem;
use App\Models\BarOrder;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

/**
 * Atomic, ml-aware bar inventory deduction and cancellation restoration.
 */
class BarInventoryService
{
    /**
     * Validate and deduct stock for a locked BarItem.
     * Supports both ml-level peg pours (30/60/90 ml) and whole-unit/bottle sales.
     */
    public function deductForLine(BarItem $item, int $qty, ?int $pourMl): void
    {
        if ($qty < 1) {
            throw new InvalidArgumentException("Quantity must be at least 1 for {$item->name}.");
        }

        $hasStockMl  = Schema::hasColumn('bar_items', 'stock_ml');
        $hasVolumeMl = Schema::hasColumn('bar_items', 'volume_ml');

        if ($pourMl !== null && $hasStockMl && $item->stock_ml !== null) {
            $neededMl = $pourMl * $qty;
            if ((int) $item->stock_ml < $neededMl) {
                throw new InvalidArgumentException(
                    "Insufficient ml stock for {$item->name} (have {$item->stock_ml} ml, need {$neededMl} ml)."
                );
            }

            $newStockMl = (int) $item->stock_ml - $neededMl;
            $item->stock_ml = $newStockMl;
            if ($hasVolumeMl && !empty($item->volume_ml) && (int) $item->volume_ml > 0) {
                $item->stock_qty = (int) floor($newStockMl / (int) $item->volume_ml);
            }
            $item->save();
            return;
        }

        if ((int) $item->stock_qty < $qty) {
            throw new InvalidArgumentException(
                "Insufficient stock for {$item->name} (have " . (int) $item->stock_qty . ", need {$qty})."
            );
        }

        $item->stock_qty = (int) $item->stock_qty - $qty;
        if ($hasStockMl && $item->stock_ml !== null && $hasVolumeMl && !empty($item->volume_ml) && (int) $item->volume_ml > 0) {
            $item->stock_ml = max(0, (int) $item->stock_ml - ($qty * (int) $item->volume_ml));
        }
        $item->save();
    }

    /**
     * Restore stock for all items in a cancelled bar order.
     */
    public function restoreForOrder(BarOrder $order): void
    {
        $hasStockMl  = Schema::hasColumn('bar_items', 'stock_ml');
        $hasVolumeMl = Schema::hasColumn('bar_items', 'volume_ml');

        $order->loadMissing('items');
        foreach ($order->items as $line) {
            $item = BarItem::where('id', $line->bar_item_id)->lockForUpdate()->first();
            if (!$item) {
                continue;
            }

            $qty = (int) $line->qty;
            $pourTotalMl = $line->pour_total_ml !== null ? (int) $line->pour_total_ml : null;

            if ($pourTotalMl !== null && $hasStockMl && $item->stock_ml !== null) {
                $item->stock_ml = (int) $item->stock_ml + $pourTotalMl;
                if ($hasVolumeMl && !empty($item->volume_ml) && (int) $item->volume_ml > 0) {
                    $item->stock_qty = (int) floor($item->stock_ml / (int) $item->volume_ml);
                }
                $item->save();
                continue;
            }

            $item->stock_qty = (int) $item->stock_qty + $qty;
            if ($hasStockMl && $item->stock_ml !== null && $hasVolumeMl && !empty($item->volume_ml) && (int) $item->volume_ml > 0) {
                $item->stock_ml = (int) $item->stock_ml + ($qty * (int) $item->volume_ml);
            }
            $item->save();
        }
    }
}
