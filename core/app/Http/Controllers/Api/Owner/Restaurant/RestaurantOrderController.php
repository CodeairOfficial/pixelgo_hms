<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Http\Resources\RestaurantOrderResource;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantOrderItem;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantTable;
use App\Models\Restaurant\RestaurantItemVariant;
use App\Models\OwnerNotification;
use App\Models\Owner;
use App\Services\NotificationService;
use App\Constants\RoleConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RestaurantOrderController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        $status = $request->status;
        $orders = RestaurantOrder::currentOwner()
            ->with(['items.item', 'items.variant', 'table', 'guest'])
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(getPaginate());

        return responseSuccess('orders_fetched', ['Orders fetched successfully'], [
            'orders' => RestaurantOrderResource::collection($orders)
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'table_id' => 'required|exists:restaurant_tables,id',
            'guest_id' => 'nullable|exists:guests,id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:restaurant_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.variant_id' => 'nullable|exists:restaurant_item_variants,id',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all());
        }

        try {
            DB::beginTransaction();

            $order = new RestaurantOrder();
            $order->vendor_id = getOwnerParentId();
            if (\Illuminate\Support\Facades\Schema::hasColumn($order->getTable(), 'hotel_id')) {
                $order->hotel_id = getCurrentHotelId();
            }
            $order->table_id = $request->table_id;
            $order->guest_id = $request->guest_id;
            $order->order_number = getTrx();
            $order->status = 0; // Pending
            $order->payment_status = 0; // Unpaid
            $order->total_amount = 0;
            $order->save();

            $totalAmount = 0;

            foreach ($request->items as $itemData) {
                $item = RestaurantItem::currentOwner()->find($itemData['item_id']);
                if (!$item) continue; // Skip invalid items

                $price = $item->price;
                $variantId = $itemData['variant_id'] ?? null;

                if ($variantId) {
                    $variant = RestaurantItemVariant::where('item_id', $item->id)->find($variantId);
                    if ($variant) {
                        $price = $variant->price;
                    }
                }

                $orderItem = new RestaurantOrderItem();
                $orderItem->vendor_id = $order->vendor_id;
                if (\Illuminate\Support\Facades\Schema::hasColumn($orderItem->getTable(), 'hotel_id')) {
                    $orderItem->hotel_id = $order->hotel_id;
                }
                $orderItem->order_id = $order->id;
                $orderItem->item_id = $item->id;
                $orderItem->variant_id = $variantId;
                $orderItem->quantity = $itemData['quantity'];
                $orderItem->price = $price;
                $orderItem->total_price = $price * $itemData['quantity'];
                $orderItem->status = 0; // Pending
                $orderItem->save();

                $totalAmount += $orderItem->total_price;
            }

            $order->total_amount = $totalAmount;
            $order->save();

            // Mark table as occupied
            $table = RestaurantTable::find($request->table_id);
            if ($table) {
                $table->is_occupied = 1;
                $table->save();
            }

            // Notification: Notify Kitchen
            $this->notificationService->notifyByRole(
                getOwnerParentId(),
                RoleConstants::getKitchenRoles(),
                'New Order #' . $order->order_number,
                'Table ' . ($table->name ?? 'Unknown') . ' has placed a new order.'
            );

            DB::commit();

            return responseSuccess('order_created', ['Order created successfully'], [
                'order' => new RestaurantOrderResource($order->load(['items.item', 'items.variant', 'table']))
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return responseError('order_failed', ['Failed to create order: ' . $e->getMessage()]);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|integer|in:0,1,2,3,9', // 0: Pending, 1: Cooking, 2: Ready, 3: Served, 9: Cancelled
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all());
        }

        $order = RestaurantOrder::currentOwner()->find($id);
        if (!$order) {
            return responseError('order_not_found', ['Order not found'], 404);
        }

        $oldStatus = $order->status;
        $order->status = $request->status;
        $order->save();

        // Notifications
        if ($request->status == 2 && $oldStatus != 2) { // Ready
            // Notify Waiters
            $this->notificationService->notifyByRole(
                getOwnerParentId(),
                RoleConstants::getServiceRoles(),
                'Order Ready #' . $order->order_number,
                'Order for Table ' . ($order->table->name ?? '') . ' is ready to serve.'
            );
        }

        return responseSuccess('status_updated', ['Order status updated']);
    }
}
