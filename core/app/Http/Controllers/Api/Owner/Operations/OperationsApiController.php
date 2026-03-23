<?php

namespace App\Http\Controllers\Api\Owner\Operations;

use App\Http\Controllers\Controller;
use App\Models\CleaningWorkflow;
use App\Models\MaintenanceTicket;
use App\Models\HousekeepingProduct;
use App\Models\HousekeepingChecklistItem;
use App\Models\LaundryOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OperationsApiController extends Controller
{
    // ─── CLEANING WORKFLOWS ────────────────────────────────────────────

    public function cleaning()
    {
        $data = CleaningWorkflow::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('cleaning', ['Cleaning workflows fetched'], ['cleaning' => $data]);
    }

    public function storeCleaning(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new CleaningWorkflow();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->room_type_id = $request->room_type_id;
        $item->frequency = $request->frequency ?? 'daily';
        $item->description = $request->description;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('cleaning_created', ['Workflow created'], ['cleaning' => $item]);
    }

    public function updateCleaning(Request $request, $id)
    {
        $item = CleaningWorkflow::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Workflow not found'], 404);
        $item->update($request->only(['name', 'room_type_id', 'frequency', 'description', 'status']));
        return responseSuccess('cleaning_updated', ['Workflow updated'], ['cleaning' => $item]);
    }

    public function destroyCleaning($id)
    {
        $item = CleaningWorkflow::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Workflow not found'], 404);
        $item->delete();
        return responseSuccess('cleaning_deleted', ['Workflow deleted']);
    }

    // ─── MAINTENANCE ───────────────────────────────────────────────────

    public function maintenance()
    {
        $data = MaintenanceTicket::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('maintenance', ['Maintenance tickets fetched'], ['maintenance' => $data]);
    }

    public function storeMaintenance(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new MaintenanceTicket();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->title = $request->title;
        $item->description = $request->description;
        $item->room_id = $request->room_id;
        $item->priority = $request->priority ?? 'medium';
        $item->status = $request->status ?? 0;
        $item->save();

        return responseSuccess('maintenance_created', ['Maintenance ticket created'], ['maintenance' => $item]);
    }

    public function updateMaintenance(Request $request, $id)
    {
        $item = MaintenanceTicket::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Ticket not found'], 404);
        $item->update($request->only(['title', 'description', 'room_id', 'priority', 'assigned_to', 'status']));
        return responseSuccess('maintenance_updated', ['Ticket updated'], ['maintenance' => $item]);
    }

    // ─── HOUSEKEEPING PRODUCTS ─────────────────────────────────────────

    public function housekeepingProducts()
    {
        $data = HousekeepingProduct::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('products', ['Products fetched'], ['products' => $data]);
    }

    public function storeHousekeepingProduct(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_name' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new HousekeepingProduct();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId() ?? 0;
        $item->product_name = $request->product_name;
        $item->quantity = $request->quantity ?? 0;
        $item->unit = $request->unit;
        $item->save();

        return responseSuccess('product_created', ['Product created'], ['product' => $item]);
    }

    public function updateHousekeepingProduct(Request $request, $id)
    {
        $item = HousekeepingProduct::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Product not found'], 404);
        
        if ($request->has('product_name')) {
            $item->product_name = $request->product_name;
        }
        if ($request->has('quantity')) {
            $item->quantity = $request->quantity;
        }
        if ($request->has('unit')) {
            $item->unit = $request->unit;
        }
        $item->save();
        
        return responseSuccess('product_updated', ['Product updated'], ['product' => $item]);
    }

    public function destroyHousekeepingProduct($id)
    {
        $item = HousekeepingProduct::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Product not found'], 404);
        $item->delete();
        return responseSuccess('product_deleted', ['Product deleted']);
    }

    // ─── HOUSEKEEPING CHECKLIST ────────────────────────────────────────

    public function housekeepingChecklist()
    {
        $data = HousekeepingChecklistItem::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('checklist', ['Checklist fetched'], ['checklist' => $data]);
    }

    public function storeChecklistItem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'task_name' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new HousekeepingChecklistItem();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId() ?? 0;
        $item->task_name = $request->task_name;
        $item->save();

        return responseSuccess('checklist_created', ['Item created'], ['checklist_item' => $item]);
    }

    public function updateChecklistItem(Request $request, $id)
    {
        $item = HousekeepingChecklistItem::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Item not found'], 404);
        
        if ($request->has('task_name')) {
            $item->task_name = $request->task_name;
            $item->save();
        }
        
        return responseSuccess('checklist_updated', ['Item updated'], ['checklist_item' => $item]);
    }

    public function destroyChecklistItem($id)
    {
        $item = HousekeepingChecklistItem::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Item not found'], 404);
        $item->delete();
        return responseSuccess('checklist_deleted', ['Item deleted']);
    }

    // ─── LAUNDRY ORDERS ────────────────────────────────────────────────

    public function laundryOrders()
    {
        $data = LaundryOrder::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('laundry', ['Laundry orders fetched'], ['laundry' => $data]);
    }

    public function storeLaundryOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id' => 'required|exists:rooms,id',
            'order_date' => 'required|date',
            'status' => 'required|in:pending,processing,completed,delivered',
            'items' => 'nullable|array',
            'items.*.product_id' => 'required|exists:hk_products,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $order = new LaundryOrder();
        $order->owner_id = getOwnerParentId();
        $order->hotel_id = getCurrentHotelId() ?? 0;
        $order->room_id = $request->room_id;
        $order->order_date = $request->order_date;
        $order->status = $request->status;
        $order->save();

        if ($request->items) {
            $totalAmount = 0;
            foreach ($request->items as $itemData) {
                $product = HousekeepingProduct::find($itemData['product_id']);
                if ($product) {
                    $item = new \App\Models\LaundryOrderItem();
                    $item->laundry_order_id = $order->id;
                    $item->product_id = $product->id;
                    $item->item_name = $product->product_name;
                    $item->quantity = $itemData['quantity'];
                    $item->unit_price = $product->price ?? 0;
                    $item->subtotal = ($product->price ?? 0) * $itemData['quantity'];
                    $item->save();
                    $totalAmount += $item->subtotal;
                }
            }
            $order->total_amount = $totalAmount;
            $order->due_amount = $totalAmount;
            $order->save();
        }

        return responseSuccess('laundry_created', ['Order created'], ['laundry' => $order]);
    }

    public function updateLaundryOrder(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,processing,completed,delivered',
            'payment_status' => 'nullable|in:unpaid,paid'
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $order = LaundryOrder::currentOwner()->find($id);
        if (!$order) return responseError('not_found', ['Order not found'], 404);
        
        $order->status = $request->status;
        if ($request->payment_status) {
            $order->payment_status = $request->payment_status;
            if ($request->payment_status == 'paid') {
                $order->paid_amount = $order->total_amount;
                $order->due_amount = 0;
            }
        }
        $order->save();
        
        return responseSuccess('laundry_updated', ['Order updated'], ['laundry' => $order]);
    }
}
