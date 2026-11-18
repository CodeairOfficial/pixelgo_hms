<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingTask;
use App\Models\Room;
use App\Models\Owner;
use App\Models\HousekeepingProduct;
use App\Models\HousekeepingChecklistItem;
use App\Models\HousekeepingTaskConsumable;
use App\Models\HousekeepingTaskChecklist;
use App\Models\LaundryOrder;
use App\Models\LaundryOrderItem;
use App\Services\OfflineSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HousekeepingController extends Controller
{
    // --- Task Management ---

    public function index(Request $request)
    {
        $q = HousekeepingTask::currentOwner()->with('room', 'staff')->orderByDesc('created_at');

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $q->where('priority', $request->priority);
        }

        if ($request->filled('room_id')) {
            $q->where('room_id', $request->room_id);
        }

        if ($request->filled('assigned_staff_id')) {
            $q->where('assigned_staff_id', $request->assigned_staff_id);
        }

        if ($request->filled('from')) {
            $q->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $q->whereDate('created_at', '<=', $request->to);
        }

        $tasks = $q->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['tasks' => $tasks]);
    }

    public function create()
    {
        
        $rooms = Room::currentOwner()->orderBy('room_number')->get(['id','room_number']);
        $staff = Owner::where('parent_id', getOwnerParentId())->where('status', 1)->orderBy('firstname')->get();
        $products = HousekeepingProduct::currentOwner()->orderBy('product_name')->get();
        $checklistItems = HousekeepingChecklistItem::currentOwner()->orderBy('task_name')->get();
        return responseSuccess('success', ['Data fetched successfully'], ['rooms' => $rooms, 'staff' => $staff, 'products' => $products, 'checklistItems' => $checklistItems]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:room_cleaning,floor_cleaning,floor_all_rooms',
            'title' => 'required|string|max:255',
            'instructions' => 'nullable|string',
            'room_id' => 'nullable|integer|exists:rooms,id',
            'floor' => 'nullable|string|max:50',
            'scheduled_for' => 'nullable|date',
            'priority' => 'nullable|in:low,medium,high',
            'assigned_staff_id' => 'nullable|integer|exists:owners,id',
            'checklist_items' => 'nullable|array',
            'checklist_items.*' => 'exists:hk_checklist_items,id',
            'products' => 'nullable|array',
            'products.*' => 'exists:hk_products,id',
            'product_quantities' => 'nullable|array',
            'product_quantities.*' => 'numeric|min:0',
        ]);

        $ownerId = getOwnerParentId();
        $hotelId = function_exists('getCurrentHotelId') ? getCurrentHotelId() : null;

        $createdTasks = [];

        $type = $request->type;
        if ($type === 'room_cleaning') {
            $task = new HousekeepingTask();
            $task->owner_id = $ownerId;
            $task->hotel_id = $hotelId;
            $task->room_id = $request->room_id;
            $task->type = 'room_cleaning';
            $task->title = $request->title;
            $task->instructions = $request->instructions;
            $task->scheduled_for = $request->scheduled_for;
            $task->priority = $request->priority ?: 'medium';
            $task->assigned_staff_id = $request->assigned_staff_id;
            $task->status = 'pending';
            $task->save();
            $createdTasks[] = $task;
        } elseif ($type === 'floor_cleaning') {
            $task = new HousekeepingTask();
            $task->owner_id = $ownerId;
            $task->hotel_id = $hotelId;
            $task->floor = $request->floor;
            $task->type = 'floor_cleaning';
            $task->title = $request->title;
            $task->instructions = $request->instructions;
            $task->scheduled_for = $request->scheduled_for;
            $task->priority = $request->priority ?: 'medium';
            $task->assigned_staff_id = $request->assigned_staff_id;
            $task->status = 'pending';
            $task->save();
            $createdTasks[] = $task;
        } else {
            $roomsQuery = Room::currentOwner()->orderBy('room_number')->select(['id','floor']);
            if ($request->floor) {
                $roomsQuery->where('floor', $request->floor);
            }
            $rooms = $roomsQuery->get();
            foreach ($rooms as $r) {
                $task = new HousekeepingTask();
                $task->owner_id = $ownerId;
                $task->hotel_id = $hotelId;
                $task->room_id = $r->id;
                $task->floor = $request->floor ?: $r->floor;
                $task->type = 'room_cleaning';
                $task->title = $request->title;
                $task->instructions = $request->instructions;
                $task->scheduled_for = $request->scheduled_for;
                $task->priority = $request->priority ?: 'medium';
                $task->assigned_staff_id = $request->assigned_staff_id;
                $task->status = 'pending';
                $task->save();
                $createdTasks[] = $task;
            }
        }

        foreach ($createdTasks as $task) {
            // Attach Checklists
            if ($request->checklist_items) {
                foreach ($request->checklist_items as $itemId) {
                     $cl = new HousekeepingTaskChecklist();
                     $cl->housekeeping_task_id = $task->id;
                     $cl->checklist_item_id = $itemId;
                     $cl->is_completed = 0;
                     $cl->save();
                }
            }
            // Attach Products
            if ($request->products) {
                foreach ($request->products as $index => $prodId) {
                    $qty = $request->product_quantities[$index] ?? 0;
                    if ($qty > 0) {
                        $cons = new HousekeepingTaskConsumable();
                        $cons->housekeeping_task_id = $task->id;
                        $cons->product_id = $prodId;
                        $cons->quantity = $qty;
                        $cons->save();
                        
                        // Decrement stock
                        $prod = HousekeepingProduct::find($prodId);
                        if ($prod) {
                            $prod->decrement('quantity', $qty);
                        }
                    }
                }
            }
        }

        return responseSuccess('success', ['Housekeeping task(s) created successfully']);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        $status = $request->status;
        if (!in_array($status, ['pending','in_progress','completed'])) { abort(422); }
        $task = HousekeepingTask::currentOwner()->findOrFail($id);
        // C1/C7: room-status / housekeeping is last-write-wins. A replayed
        // offline update under the same key is a duplicate, not a re-apply.
        $idempotencyKey = (string) $request->input('idempotency_key', '');
        $ownerId = (int) (auth('sanctum')->user()->id ?? getOwnerParentId());
        if ($idempotencyKey !== '' && OfflineSyncService::priorResult($ownerId, $idempotencyKey)) {
            return responseSuccess('duplicate', ['Status already applied under this key'], ['duplicate' => true]);
        }
        $task->status = $status;
        // S5: completed_at exists on housekeeping_tasks — stamp it when
        // the task completes (AdminDashboard reads it for staff stats).
        $task->completed_at = $status === 'completed' ? now() : null;
        $task->save();
        if ($idempotencyKey !== '') {
            OfflineSyncService::record($ownerId, $idempotencyKey, 'housekeeping', '/housekeeping/status/' . $id, ['status' => $status], 'applied');
        }
        return responseSuccess('success', ['Status updated']);
    }

    public function show($id)
    {
        $task = HousekeepingTask::currentOwner()->with('room', 'staff')->findOrFail($id);
        $checklists = HousekeepingTaskChecklist::where('housekeeping_task_id', $task->id)->with('checklistItem')->orderBy('id')->get();
        $consumables = HousekeepingTaskConsumable::where('housekeeping_task_id', $task->id)->with('product')->orderBy('id')->get();

        return responseSuccess('success', ['Data fetched successfully'], [
            'task' => $task,
            'checklists' => $checklists,
            'consumables' => $consumables,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'instructions' => 'nullable|string',
            'priority' => 'nullable|in:low,medium,high',
            'assigned_staff_id' => 'nullable|integer|exists:owners,id',
            'scheduled_for' => 'nullable|date',
            'status' => 'nullable|in:pending,in_progress,completed',
        ]);

        $task = HousekeepingTask::currentOwner()->findOrFail($id);
        $task->title = $request->filled('title') ? $request->title : $task->title;
        $task->instructions = $request->has('instructions') ? ($request->instructions ?: null) : $task->instructions;
        $task->priority = $request->filled('priority') ? $request->priority : $task->priority;
        $task->assigned_staff_id = $request->has('assigned_staff_id') ? $request->assigned_staff_id : $task->assigned_staff_id;
        $task->scheduled_for = $request->has('scheduled_for') ? $request->scheduled_for : $task->scheduled_for;
        if ($request->filled('status')) {
            $task->status = $request->status;
            // S5: keep completed_at in sync with the status (see updateStatus).
            $task->completed_at = $request->status === 'completed' ? now() : null;
        }
        $task->save();

        return responseSuccess('success', ['Task updated successfully'], ['task' => $task]);
    }

    public function delete($id)
    {
        $task = HousekeepingTask::currentOwner()->findOrFail($id);

        DB::transaction(function () use ($task) {
            $consumables = HousekeepingTaskConsumable::where('housekeeping_task_id', $task->id)->get();
            foreach ($consumables as $c) {
                $prod = HousekeepingProduct::currentOwner()->find($c->product_id);
                if ($prod) {
                    $prod->increment('quantity', (int) $c->quantity);
                }
            }

            HousekeepingTaskChecklist::where('housekeeping_task_id', $task->id)->delete();
            HousekeepingTaskConsumable::where('housekeeping_task_id', $task->id)->delete();
            $task->delete();
        });

        return responseSuccess('success', ['Task deleted successfully']);
    }

    public function toggleChecklistItem($id, $checklistId)
    {
        $task = HousekeepingTask::currentOwner()->findOrFail($id);
        $row = HousekeepingTaskChecklist::where('housekeeping_task_id', $task->id)
            ->where('checklist_item_id', $checklistId)
            ->firstOrFail();
        $row->is_completed = !$row->is_completed;
        $row->save();

        return responseSuccess('success', ['Checklist updated'], ['is_completed' => (int) $row->is_completed]);
    }

    public function updateConsumables(Request $request, $id)
    {
        $request->validate([
            'products' => 'nullable|array',
            'products.*' => 'exists:hk_products,id',
            'product_quantities' => 'nullable|array',
            'product_quantities.*' => 'numeric|min:0',
        ]);

        $task = HousekeepingTask::currentOwner()->findOrFail($id);

        $products = $request->products ?: [];
        $qtys = $request->product_quantities ?: [];

        $desired = [];
        foreach ($products as $i => $productId) {
            $qty = (int) ($qtys[$i] ?? 0);
            if ($qty > 0) {
                $desired[(int) $productId] = $qty;
            }
        }

        DB::transaction(function () use ($task, $desired) {
            $existing = HousekeepingTaskConsumable::where('housekeeping_task_id', $task->id)->get()->keyBy('product_id');

            foreach ($desired as $productId => $newQty) {
                $oldQty = $existing->has($productId) ? (int) $existing[$productId]->quantity : 0;
                $delta = $newQty - $oldQty;
                $prod = HousekeepingProduct::currentOwner()->find($productId);
                if ($prod && $delta > 0) {
                    if ((int) $prod->quantity < $delta) {
                        abort(422);
                    }
                    $prod->decrement('quantity', $delta);
                }
                if ($prod && $delta < 0) {
                    $prod->increment('quantity', abs($delta));
                }

                if ($existing->has($productId)) {
                    $existing[$productId]->quantity = $newQty;
                    $existing[$productId]->save();
                } else {
                    HousekeepingTaskConsumable::create([
                        'housekeeping_task_id' => $task->id,
                        'product_id' => $productId,
                        'quantity' => $newQty,
                    ]);
                }
            }

            foreach ($existing as $productId => $row) {
                if (!isset($desired[(int) $productId])) {
                    $prod = HousekeepingProduct::currentOwner()->find($productId);
                    if ($prod) {
                        $prod->increment('quantity', (int) $row->quantity);
                    }
                    $row->delete();
                }
            }
        });

        return responseSuccess('success', ['Consumables updated successfully']);
    }

    // --- Product Management ---

    public function productIndex()
    {
        
        $products = HousekeepingProduct::currentOwner()->orderBy('product_name')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['products' => $products]);
    }

    public function productStore(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:100',
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:20',
        ]);

        $product = new HousekeepingProduct();
        $product->owner_id = getOwnerParentId();
        $product->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $product->product_name = $request->product_name;
        $product->quantity = $request->quantity;
        $product->unit = $request->unit;
        $product->save();

        return responseSuccess('success', ['Product added successfully']);
    }

    public function productUpdate(Request $request, $id)
    {
         $request->validate([
            'product_name' => 'required|string|max:100',
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:20',
        ]);

        $product = HousekeepingProduct::currentOwner()->findOrFail($id);
        $product->product_name = $request->product_name;
        $product->quantity = $request->quantity;
        $product->unit = $request->unit;
        $product->save();

        return responseSuccess('success', ['Product updated successfully']);
    }
    
    public function productDelete($id)
    {
        $product = HousekeepingProduct::currentOwner()->findOrFail($id);
        $product->delete();
        return responseSuccess('success', ['Product deleted successfully']);
    }

    // --- Checklist Management ---

    public function checklistIndex()
    {
        
        $checklistItems = HousekeepingChecklistItem::currentOwner()->orderBy('task_name')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['checklistItems' => $checklistItems]);
    }

    public function checklistStore(Request $request)
    {
        $request->validate([
            'task_name' => 'required|string|max:100',
        ]);

        $item = new HousekeepingChecklistItem();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $item->task_name = $request->task_name;
        $item->save();

        return responseSuccess('success', ['Checklist item added successfully']);
    }

    public function checklistUpdate(Request $request, $id)
    {
        $request->validate([
            'task_name' => 'required|string|max:100',
        ]);

        $item = HousekeepingChecklistItem::currentOwner()->findOrFail($id);
        $item->task_name = $request->task_name;
        $item->save();

        return responseSuccess('success', ['Checklist item updated successfully']);
    }
    
    public function checklistDelete($id)
    {
        $item = HousekeepingChecklistItem::currentOwner()->findOrFail($id);
        $item->delete();
        return responseSuccess('success', ['Checklist item deleted successfully']);
    }

    // --- Laundry Management ---

    public function laundryIndex()
    {
        
        $orders = LaundryOrder::currentOwner()->with('guest', 'room', 'items.product')->orderByDesc('created_at')->paginate(getPaginate());
        $products = HousekeepingProduct::currentOwner()->get();
        $rooms = Room::currentOwner()->get();
        return responseSuccess('success', ['Data fetched successfully'], ['orders' => $orders, 'products' => $products, 'rooms' => $rooms]);
    }

    public function laundryStore(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'order_date' => 'required|date',
            'status' => 'required|in:pending,processing,completed,delivered',
            'items' => 'nullable|array',
            'items.*.product_id' => 'required|exists:hk_products,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);

        $order = new LaundryOrder();
        $order->owner_id = getOwnerParentId();
        $order->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $order->room_id = $request->room_id;
        $order->order_date = $request->order_date;
        $order->status = $request->status;
        $order->save();

        if ($request->items) {
            $totalAmount = 0;
            foreach ($request->items as $itemData) {
                $product = HousekeepingProduct::find($itemData['product_id']);
                if ($product) {
                    $item = new LaundryOrderItem();
                    $item->laundry_order_id = $order->id;
                    $item->product_id = $product->id;
                    $item->item_name = $product->product_name;
                    $item->quantity = $itemData['quantity'];
                    $item->unit_price = $product->price;
                    $item->subtotal = $product->price * $itemData['quantity'];
                    $item->save();
                    $totalAmount += $item->subtotal;
                }
            }
            $order->total_amount = $totalAmount;
            $order->due_amount = $totalAmount; // Assuming unpaid initially
            $order->save();
        }

        return responseSuccess('success', ['Laundry order created successfully']);
    }

    public function laundryUpdate(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,delivered',
            'payment_status' => 'nullable|in:unpaid,paid'
        ]);

        $order = LaundryOrder::currentOwner()->findOrFail($id);
        $order->status = $request->status;
        if ($request->payment_status) {
            $order->payment_status = $request->payment_status;
            if ($request->payment_status == 'paid') {
                $order->paid_amount = $order->total_amount;
                $order->due_amount = 0;
            }
        }
        $order->save();

        return responseSuccess('success', ['Laundry order updated successfully']);
    }

    public function laundryDelete($id)
    {
        $order = LaundryOrder::currentOwner()->findOrFail($id);
        $order->delete();
        return responseSuccess('success', ['Laundry order deleted successfully']);
    }

    // --- QR Code Management ---

    public function qrCodeIndex()
    {
        
        $rooms = Room::currentOwner()->orderBy('room_number')->get(['id', 'room_number', 'room_type_id']);
        return responseSuccess('success', ['Data fetched successfully'], ['rooms' => $rooms]);
    }

    public function qrCodeScan(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
        ]);

        $room = Room::currentOwner()->findOrFail($request->room_id);
        
        $this->createCleaningTask($room);

        return responseSuccess('success', ['Cleaning task started for Room ' . $room->room_number]);
    }

    public function qrCodeScanAction($id)
    {
        $room = Room::currentOwner()->findOrFail($id);
        
        $this->createCleaningTask($room);

        return responseSuccess('success', ['Cleaning task started for Room ' . $room->room_number]);
        return redirect()->route('owner.housekeeping.index')->withNotify($notify);
    }

    protected function createCleaningTask($room)
    {
        $task = new HousekeepingTask();
        $task->owner_id = getOwnerParentId();
        $task->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $task->room_id = $room->id;
        $task->type = 'room_cleaning';
        $task->title = 'QR Scan: Cleaning Started';
        $task->status = 'in_progress';
        $task->priority = 'high';
        $task->scheduled_for = now();
        $task->save();
    }
}
