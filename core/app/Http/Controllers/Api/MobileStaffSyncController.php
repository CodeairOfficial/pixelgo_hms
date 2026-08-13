<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RestaurantOrder;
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
                $order = new RestaurantOrder();
                $order->owner_id = auth()->id() ?? getOwnerParentId();
                $order->outlet_id = $orderData['outlet_id'];
                $order->table_number = $orderData['table_number'];
                $order->items_json = json_encode($orderData['items']);
                $order->status = 'pending';
                $order->source = 'mobile_waiter_offline_sync';
                $order->save();

                event(new KotOrderCreated($order->id, $order->table_number, $orderData['items'], $order->outlet_id));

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
