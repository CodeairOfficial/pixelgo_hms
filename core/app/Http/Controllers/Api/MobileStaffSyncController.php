<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantTable;
use App\Models\HousekeepingTask;
use App\Events\KotOrderCreated;
use Illuminate\Support\Facades\Log;

class MobileStaffSyncController extends Controller
{
    /**
     * Sync offline batch KOT orders submitted by mobile staff waiters.
     */
    public function syncOfflineKot(Request $request)
    {
        $request->validate([
            'orders' => 'required|array|min:1',
            'orders.*.table_number' => 'required|string',
            'orders.*.items' => 'required|array',
            'orders.*.outlet_id' => 'required|integer',
        ]);

        $syncedOrders = [];

        foreach ($request->orders as $orderData) {
            try {
                // S5: the top-level App\Models\RestaurantOrder is an empty
                // class — the real order model (items()/table() relations)
                // is App\Models\Restaurant\RestaurantOrder. restaurant_orders
                // has no table_number / items_json / source columns: the
                // table is resolved by name within the outlet, items become
                // RestaurantOrderItem rows (as PosController does), and the
                // origin is recorded in source_channel.
                $table = RestaurantTable::where('outlet_id', $orderData['outlet_id'])
                    ->where('name', $orderData['table_number'])
                    ->first();

                $order = new RestaurantOrder();
                $order->vendor_id = getOwnerParentId();
                $order->owner_id = getOwnerParentId();
                $order->outlet_id = $orderData['outlet_id'];
                $order->table_id = $table ? $table->id : null;
                $order->mode = 'dine_in';
                $order->subtotal = 0;
                $order->tax_total = 0;
                $order->discount_total = 0;
                $order->grand_total = 0;
                $order->paid_amount = 0;
                $order->status = 'in_kitchen';
                $order->kitchen_status = 'received';
                $order->in_kitchen_at = now();
                $order->source_channel = 'mobile_waiter_offline_sync';
                $order->save();

                $totalAmount = 0;
                foreach ($orderData['items'] as $itemData) {
                    $item = RestaurantItem::currentOwner()->find($itemData['id'] ?? null);
                    if (!$item) {
                        continue;
                    }
                    $price = $item->price;
                    $variantId = null;
                    if (!empty($itemData['variant_id'])) {
                        $variant = \App\Models\Restaurant\RestaurantItemVariant::find($itemData['variant_id']);
                        if ($variant && $variant->item_id == $item->id) {
                            $price = $variant->price;
                            $variantId = $variant->id;
                        }
                    }
                    $lineTotal = (float) $price * (int) ($itemData['quantity'] ?? 1);
                    $order->items()->create([
                        'item_id' => $item->id,
                        'variant_id' => $variantId,
                        'qty' => (int) ($itemData['quantity'] ?? 1),
                        'price' => $price,
                        'total' => $lineTotal,
                    ]);
                    $totalAmount += $lineTotal;
                }

                // Tax is computed at billing time; the synced order carries
                // the line sum so totals are never silently zero.
                $order->subtotal = $totalAmount;
                $order->grand_total = $totalAmount;
                $order->save();

                event(new KotOrderCreated($order->id, (string) $orderData['table_number'], $orderData['items'], (int) $order->outlet_id));

                $syncedOrders[] = [
                    'local_client_id' => $orderData['client_id'] ?? null,
                    'server_order_id' => $order->id,
                    'status' => 'synced',
                ];
            } catch (\Exception $e) {
                Log::error("Offline KOT Sync Error: " . $e->getMessage());
                $syncedOrders[] = [
                    'local_client_id' => $orderData['client_id'] ?? null,
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Offline KOT batch synced successfully.',
            'results' => $syncedOrders,
        ]);
    }

    /**
     * Update housekeeping task status from staff mobile app.
     */
    public function updateHousekeepingStatus(Request $request)
    {
        $request->validate([
            'task_id' => 'required|integer|exists:housekeeping_tasks,id',
            'status' => 'required|string|in:pending,in_progress,completed,inspected',
            'notes' => 'nullable|string',
        ]);

        $task = HousekeepingTask::findOrFail($request->task_id);
        $task->status = $request->status;
        if ($request->filled('notes')) {
            $task->notes = $request->notes;
        }
        if ($request->status === 'completed') {
            $task->completed_at = now();
        }
        $task->save();

        return response()->json([
            'status' => true,
            'message' => 'Housekeeping task status updated successfully.',
            'task' => $task,
        ]);
    }
}
