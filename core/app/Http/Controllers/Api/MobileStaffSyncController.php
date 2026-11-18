<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantOrderItem;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantItemVariant;
use App\Models\Restaurant\RestaurantTable;
use App\Models\HousekeepingTask;
use App\Events\KotOrderCreated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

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
        $ownerId = getOwnerParentId();

        foreach ($request->orders as $orderData) {
            try {
                $order = DB::transaction(function () use ($orderData, $ownerId) {
                    $order = new RestaurantOrder();
                    $order->owner_id = $ownerId;
                    $order->vendor_id = $ownerId;
                    $order->outlet_id = $orderData['outlet_id'];
                    if (Schema::hasColumn($order->getTable(), 'hotel_id')) {
                        $order->hotel_id = getCurrentHotelId();
                    }
                    // The mobile client sends a table name (e.g. "T1"); the
                    // table is a real column (table_id) on restaurant_orders.
                    $table = RestaurantTable::forCurrentVendor()
                        ->where('name', $orderData['table_number'])
                        ->first();
                    $order->table_id = $table?->id;
                    $order->mode = 'dine_in';
                    $order->source_channel = 'mobile_waiter_offline_sync';
                    $order->channel_payload = json_encode($orderData);
                    $order->status = 'in_kitchen';
                    $order->kitchen_status = 'received';
                    $order->in_kitchen_at = now();
                    $order->guest_name_snapshot = $orderData['guest_name'] ?? null;
                    $order->booking_id = $orderData['booking_id'] ?? null;
                    $order->subtotal = 0;
                    $order->tax_total = 0;
                    $order->discount_total = 0;
                    $order->grand_total = 0;
                    $order->paid_amount = 0;
                    $order->save();

                    $subtotal = 0;
                    foreach ($orderData['items'] as $itemData) {
                        $itemId = $itemData['id'] ?? $itemData['item_id'] ?? null;
                        $item = $itemId ? RestaurantItem::currentOwner()->find($itemId) : null;
                        if (!$item) {
                            continue;
                        }
                        $qty = max(1, (int) ($itemData['quantity'] ?? $itemData['qty'] ?? 1));
                        $price = (float) $item->price;
                        if (!empty($itemData['variant_id'])) {
                            $variant = RestaurantItemVariant::currentOwner()->find($itemData['variant_id']);
                            if ($variant && $variant->item_id == $item->id) {
                                $price = (float) $variant->price;
                            }
                        }
                        $lineTotal = $price * $qty;
                        RestaurantOrderItem::create([
                            'order_id' => $order->id,
                            'item_id' => $item->id,
                            'variant_id' => $itemData['variant_id'] ?? null,
                            'qty' => $qty,
                            'price' => $price,
                            'total' => $lineTotal,
                        ]);
                        $subtotal += $lineTotal;
                    }
                    $order->subtotal = $subtotal;
                    $order->grand_total = $subtotal;
                    $order->save();

                    return $order;
                });

                event(new KotOrderCreated($order->id, (string) $orderData['table_number'], $orderData['items'], (int) $orderData['outlet_id']));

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
