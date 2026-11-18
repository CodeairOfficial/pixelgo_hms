<?php

namespace App\Http\Controllers\Owner;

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
use Illuminate\Http\Request;

class HousekeepingController extends Controller
{
    // --- Task Management ---

    public function index()
    {
        $pageTitle = 'Housekeeping Tasks';
        $emptyMessage = 'No housekeeping tasks found.';
        $tasks = HousekeepingTask::currentOwner()->with('room', 'staff')->orderByDesc('created_at')->paginate(getPaginate());
        return view('owner.housekeeping.index', compact('pageTitle','emptyMessage','tasks'));
    }

    public function create()
    {
        $pageTitle = 'Add Housekeeping Task';
        $rooms = Room::currentOwner()->orderBy('room_number')->get(['id','room_number']);
        $staff = Owner::where('parent_id', getOwnerParentId())->where('status', 1)->orderBy('firstname')->get();
        $products = HousekeepingProduct::currentOwner()->orderBy('product_name')->get();
        $checklistItems = HousekeepingChecklistItem::currentOwner()->orderBy('task_name')->get();
        return view('owner.housekeeping.create', compact('pageTitle', 'rooms', 'staff', 'products', 'checklistItems'));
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

        $notify[] = ['success', 'Housekeeping task(s) created successfully'];
        return back()->withNotify($notify);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);
        $status = $request->status;
        if (!in_array($status, ['pending','in_progress','completed'])) { abort(422); }
        $task = HousekeepingTask::currentOwner()->findOrFail($id);
        $task->status = $status;
        // S5: completed_at exists on housekeeping_tasks — stamp it when
        // the task completes (AdminDashboard reads it for staff stats).
        $task->completed_at = $status === 'completed' ? now() : null;
        $task->save();
        $notify[] = ['success', 'Status updated'];
        return back()->withNotify($notify);
    }

    // --- Product Management ---

    public function productIndex()
    {
        $pageTitle = 'Housekeeping Products';
        $products = HousekeepingProduct::currentOwner()->orderBy('product_name')->paginate(getPaginate());
        return view('owner.housekeeping.products', compact('pageTitle', 'products'));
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

        $notify[] = ['success', 'Product added successfully'];
        return back()->withNotify($notify);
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

        $notify[] = ['success', 'Product updated successfully'];
        return back()->withNotify($notify);
    }
    
    public function productDelete($id)
    {
        $product = HousekeepingProduct::currentOwner()->findOrFail($id);
        $product->delete();
        $notify[] = ['success', 'Product deleted successfully'];
        return back()->withNotify($notify);
    }

    // --- Checklist Management ---

    public function checklistIndex()
    {
        $pageTitle = 'Checklist Items';
        $checklistItems = HousekeepingChecklistItem::currentOwner()->orderBy('task_name')->paginate(getPaginate());
        return view('owner.housekeeping.checklist_items', compact('pageTitle', 'checklistItems'));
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

        $notify[] = ['success', 'Checklist item added successfully'];
        return back()->withNotify($notify);
    }

    public function checklistUpdate(Request $request, $id)
    {
        $request->validate([
            'task_name' => 'required|string|max:100',
        ]);

        $item = HousekeepingChecklistItem::currentOwner()->findOrFail($id);
        $item->task_name = $request->task_name;
        $item->save();

        $notify[] = ['success', 'Checklist item updated successfully'];
        return back()->withNotify($notify);
    }
    
    public function checklistDelete($id)
    {
        $item = HousekeepingChecklistItem::currentOwner()->findOrFail($id);
        $item->delete();
        $notify[] = ['success', 'Checklist item deleted successfully'];
        return back()->withNotify($notify);
    }

    // --- Laundry Management ---

    public function laundryIndex()
    {
        $pageTitle = 'Laundry Orders';
        $orders = LaundryOrder::currentOwner()->with('guest', 'room', 'items.product')->orderByDesc('created_at')->paginate(getPaginate());
        $products = HousekeepingProduct::currentOwner()->get();
        $rooms = Room::currentOwner()->get();
        return view('owner.housekeeping.laundry_orders', compact('pageTitle', 'orders', 'products', 'rooms'));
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

        $notify[] = ['success', 'Laundry order created successfully'];
        return back()->withNotify($notify);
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

        $notify[] = ['success', 'Laundry order updated successfully'];
        return back()->withNotify($notify);
    }

    public function laundryDelete($id)
    {
        $order = LaundryOrder::currentOwner()->findOrFail($id);
        $order->delete();
        $notify[] = ['success', 'Laundry order deleted successfully'];
        return back()->withNotify($notify);
    }

    // --- QR Code Management ---

    public function qrCodeIndex()
    {
        $pageTitle = 'Room QR Codes';
        $rooms = Room::currentOwner()->orderBy('room_number')->get(['id', 'room_number', 'room_type_id']);
        return view('owner.housekeeping.qr_codes', compact('pageTitle', 'rooms'));
    }

    public function qrCodeScan(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
        ]);

        $room = Room::currentOwner()->findOrFail($request->room_id);
        
        $this->createCleaningTask($room);

        $notify[] = ['success', 'Cleaning task started for Room ' . $room->room_number];
        return back()->withNotify($notify);
    }

    public function qrCodeScanAction($id)
    {
        $room = Room::currentOwner()->findOrFail($id);
        
        $this->createCleaningTask($room);

        $notify[] = ['success', 'Cleaning task started for Room ' . $room->room_number];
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
