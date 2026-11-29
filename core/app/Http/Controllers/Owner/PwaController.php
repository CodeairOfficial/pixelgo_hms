<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\HousekeepingTask;
use App\Models\HousekeepingTaskChecklist;
use App\Models\Restaurant\RestaurantTable;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantItem;
use App\Models\BarOrder;
use App\Models\BarItem;
use App\Models\BarOrderItem;
use App\Models\Hotel;
use App\Models\Owner;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PwaController extends Controller
{
    private $translations;

    public function __construct()
    {
        $this->translations = [
            'en' => [
                'staff_app' => 'Ground Staff App',
                'dashboard' => 'Dashboard',
                'housekeeping' => 'Housekeeping',
                'waiter' => 'Waiter Orders',
                'mark_clean' => 'Mark Clean',
                'mark_dirty' => 'Mark Dirty',
                'cleaning' => 'Cleaning',
                'clean' => 'Clean',
                'dirty' => 'Dirty',
                'room' => 'Room',
                'table' => 'Table',
                'status' => 'Status',
                'place_order' => 'Place Order',
                'items' => 'Items',
                'served' => 'Served',
                'pending' => 'Pending',
                'select_table' => 'Select Table',
                'add_item' => 'Add Item',
                'total' => 'Total',
                'submit_order' => 'Submit Order',
                'tasks' => 'Tasks',
                'all_rooms' => 'All Rooms',
                'switch_property' => 'Switch Property',
                'log_out' => 'Log Out',
                'language' => 'Language',
                'kot' => 'KOT List',
                'fnb' => 'Food & Beverage',
                'bar' => 'Bar / Liquor',
                'active_property' => 'Active Property',
                'no_rooms' => 'No rooms found.',
                'no_tables' => 'No tables found.',
                'order_placed' => 'Order placed successfully!',
                'welcome' => 'Welcome',
                'view_details' => 'View Details',
                'close' => 'Close',
                'save' => 'Save',
                'select_category' => 'Select Category',
                'search_items' => 'Search items...',
                'view_cart' => 'View Cart',
                'cart' => 'Cart'
            ],
            'hi' => [
                'staff_app' => 'ग्राउंड स्टाफ ऐप',
                'dashboard' => 'डैशबोर्ड',
                'housekeeping' => 'सफाई व्यवस्था',
                'waiter' => 'वेटर ऑर्डर',
                'mark_clean' => 'साफ चिह्नित करें',
                'mark_dirty' => 'गंदा चिह्नित करें',
                'cleaning' => 'सफाई जारी',
                'clean' => 'साफ',
                'dirty' => 'गंदा',
                'room' => 'कमरा',
                'table' => 'टेबल',
                'status' => 'स्थिति',
                'place_order' => 'ऑर्डर करें',
                'items' => 'सामग्री',
                'served' => 'परोसा गया',
                'pending' => 'लंबित',
                'select_table' => 'टेबल चुनें',
                'add_item' => 'सामग्री जोड़ें',
                'total' => 'कुल',
                'submit_order' => 'ऑर्डर भेजें',
                'tasks' => 'कार्य',
                'all_rooms' => 'सभी कमरे',
                'switch_property' => 'संपत्ति बदलें',
                'log_out' => 'लॉग आउट',
                'language' => 'भाषा',
                'kot' => 'केओटी सूची',
                'fnb' => 'भोजन और पेय',
                'bar' => 'बार / शराब',
                'active_property' => 'सक्रिय संपत्ति',
                'no_rooms' => 'कोई कमरा नहीं मिला।',
                'no_tables' => 'कोई टेबल नहीं मिला।',
                'order_placed' => 'ऑर्डर सफलतापूर्वक भेजा गया!',
                'welcome' => 'स्वागत है',
                'view_details' => 'विवरण देखें',
                'close' => 'बंद करें',
                'save' => 'सहेजें',
                'select_category' => 'श्रेणी चुनें',
                'search_items' => 'सामग्री खोजें...',
                'view_cart' => 'कार्ट देखें',
                'cart' => 'कार्ट'
            ],
            'kn' => [
                'staff_app' => 'ಗ್ರೌಂಡ್ ಸ್ಟಾಫ್ ಆಪ್',
                'dashboard' => 'ಡ್ಯಾಶ್‌ಬೋರ್ಡ್',
                'housekeeping' => 'ಮನೆಕೆಲಸ',
                'waiter' => 'ವೇಟರ್ ಆರ್ಡರ್‌ಗಳು',
                'mark_clean' => 'ಸ್ವಚ್ಛ ಎಂದು ಗುರುತಿಸು',
                'mark_dirty' => 'ಕೊಳಕು ಎಂದು ಗುರುತಿಸು',
                'cleaning' => 'ಸ್ವಚ್ಛಗೊಳಿಸಲಾಗುತ್ತಿದೆ',
                'clean' => 'ಸ್ವಚ್ಛ',
                'dirty' => 'ಕೊಳಕು',
                'room' => 'ಕೊಠಡಿ',
                'table' => 'ಮೇಜು',
                'status' => 'ಸ್ಥಿತಿ',
                'place_order' => 'ಆರ್ಡರ್ ಮಾಡಿ',
                'items' => 'ಐಟಂಗಳು',
                'served' => 'ಬಡಿಸಲಾಗಿದೆ',
                'pending' => 'ಬಾಕಿ ಇದೆ',
                'select_table' => 'ಮೇಜು ಆಯ್ಕೆಮಾಡಿ',
                'add_item' => 'ಐಟಂ ಸೇರಿಸಿ',
                'total' => 'ಒಟ್ಟು',
                'submit_order' => 'ಆರ್ಡರ್ ಸಲ್ಲಿಸಿ',
                'tasks' => 'ಕೆಲಸಗಳು',
                'all_rooms' => 'ಎಲ್ಲಾ ಕೊಠಡಿಗಳು',
                'switch_property' => 'ಆಸ್ತಿ ಬದಲಾಯಿಸಿ',
                'log_out' => 'ಲಾಗ್ ಔಟ್',
                'language' => 'ಭಾಷೆ',
                'kot' => 'ಕೋಟಿ ಪಟ್ಟಿ',
                'fnb' => 'ಆಹಾರ ಮತ್ತು ಪಾನೀಯ',
                'bar' => 'ಬಾರ್ / ಲಿಕ್ಕರ್',
                'active_property' => 'ಸಕ್ರಿಯ ಆಸ್తి',
                'no_rooms' => 'ಯಾವುದೇ ಕೊಠಡಿಗಳು ಕಂಡುಬಂದಿಲ್ಲ.',
                'no_tables' => 'ಯಾವುದೇ ಮೇಜುಗಳು ಕಂಡುಬಂದಿಲ್ಲ.',
                'order_placed' => 'ಆರ್ಡರ್ ಯಶಸ್ವಿಯಾಗಿ ಸಲ್ಲಿಕೆಯಾಗಿದೆ!',
                'welcome' => 'ಸ್ವಾಗత',
                'view_details' => 'ವಿವರಗಳನ್ನು ನೋಡಿ',
                'close' => 'ಮುಚ್ಚಿ',
                'save' => 'ಉಳಿಸಿ',
                'select_category' => 'ವರ್ಗ ಆಯ್ಕೆಮಾಡಿ',
                'search_items' => 'ಐಟಂಗಳನ್ನು ಹುಡುಕಿ...',
                'view_cart' => 'ಕಾರ್ಟ್ ನೋಡಿ',
                'cart' => 'ಕಾರ್ಟ್'
            ],
            'ta' => [
                'staff_app' => 'பணியாளர் மொபைல் செயலி',
                'dashboard' => 'டாஷ்போர்டு',
                'housekeeping' => 'வீட்டு பராமரிப்பு',
                'waiter' => 'வெயிட்டர் ஆர்டர்கள்',
                'mark_clean' => 'சுத்தம் என குறிக்கவும்',
                'mark_dirty' => 'அழுக்கு என குறிக்கவும்',
                'cleaning' => 'சுத்தம் செய்யப்படுகிறது',
                'clean' => 'சுத்தம்',
                'dirty' => 'அழுக்கு',
                'room' => 'அறை',
                'table' => 'மேஜை',
                'status' => 'நிலை',
                'place_order' => 'ஆர்டர் செய்',
                'items' => 'பொருட்கள்',
                'served' => 'பரிமாறப்பட்டது',
                'pending' => 'நிலுவையில்',
                'select_table' => 'மேஜையைத் தேர்ந்தெடு',
                'add_item' => 'பொருள் சேர்',
                'total' => 'மொத்தம்',
                'submit_order' => 'ஆர்டர் சமர்ப்பி',
                'tasks' => 'பணிகள்',
                'all_rooms' => 'அனைத்து அறைகள்',
                'switch_property' => 'சொத்து மாற்று',
                'log_out' => 'வெளியேறு',
                'language' => 'மொழி',
                'kot' => 'கோட் பட்டியல்',
                'fnb' => 'உணவு மற்றும் பானம்',
                'bar' => 'மதுக்கூடம்',
                'active_property' => 'செயலில் உள்ள சொத்து',
                'no_rooms' => 'அறைகள் எதுவும் இல்லை.',
                'no_tables' => 'மேஜைகள் எதுவும் இல்லை.',
                'order_placed' => 'ஆர்டர் வெற்றிகரமாக சமர்ப்பிக்கப்பட்டது!',
                'welcome' => 'வரவேற்பு',
                'view_details' => 'விவரங்களை காண்க',
                'close' => 'மூடு',
                'save' => 'சேமி',
                'select_category' => 'வகை தேர்ந்தெடு',
                'search_items' => 'பொருட்களை தேடு...',
                'view_cart' => 'கூடையை பார்',
                'cart' => 'கூடை'
            ],
            'te' => [
                'staff_app' => 'సిబ్బంది మొబైల్ యాప్',
                'dashboard' => 'డాష్‌బోర్డ్',
                'housekeeping' => 'హౌస్ కీపింగ్',
                'waiter' => 'వెయిటర్ ఆర్డర్లు',
                'mark_clean' => 'శుభ్రంగా గుర్తించు',
                'mark_dirty' => 'మురికిగా గుర్తించు',
                'cleaning' => 'శుభ్రం చేస్తున్నారు',
                'clean' => 'శుభ్రం',
                'dirty' => 'మురికి',
                'room' => 'గది',
                'table' => 'టేబుల్',
                'status' => 'స్థితి',
                'place_order' => 'ఆర్డర్ చేయండి',
                'items' => 'ఐటమ్స్',
                'served' => 'వడ్డించారు',
                'pending' => 'పెండింగ్',
                'select_table' => 'టేబుల్ ఎంచుకోండి',
                'add_item' => 'ఐటమ్ జోడించు',
                'total' => 'మొత్తం',
                'submit_order' => 'ఆర్డర్ సమర్పించు',
                'tasks' => 'పనులు',
                'all_rooms' => 'అన్ని గదులు',
                'switch_property' => 'ఆస్తి మార్చండి',
                'log_out' => 'లాగ్ అవుట్',
                'language' => 'భాష',
                'kot' => 'కోట్ జాబితా',
                'fnb' => 'ఆహారం & పానీయాలు',
                'bar' => 'బార్ / మద్యం',
                'active_property' => 'సక్రియ ఆస్తి',
                'no_rooms' => 'గదులు కనుగొనబడలేదు.',
                'no_tables' => 'ఆసనాలు కనుగొనబడలేదు.',
                'order_placed' => 'ఆర్డర్ విజయవంతంగా సమర్పించబడింది!',
                'welcome' => 'స్వాగతం',
                'view_details' => 'వివరాలు చూడండి',
                'close' => 'మూసివేయి',
                'save' => 'సేవ్ చేయి',
                'select_category' => 'వర్గాన్ని ఎంచుకోండి',
                'search_items' => 'ఐటమ్స్ వెతకండి...',
                'view_cart' => 'కార్ట్ చూడండి',
                'cart' => 'కార్ట్'
            ]
        ];
    }

    private function getLang()
    {
        return session()->get('pwa_lang', 'en');
    }

    private function getTrans()
    {
        $lang = $this->getLang();
        return $this->translations[$lang] ?? $this->translations['en'];
    }

    public function changeLanguage($lang)
    {
        if (array_key_exists($lang, $this->translations)) {
            session()->put('pwa_lang', $lang);
        }
        return back();
    }

    public function dashboard()
    {
        $pageTitle = 'Ground Staff Dashboard';
        $owner = authOwner();
        if (!$owner) {
            $notify[] = ['error', 'Session expired. Please log in again.'];
            return to_route('owner.login')->withNotify($notify);
        }

        $ownerId = ($owner->parent_id > 0) ? $owner->parent_id : $owner->id;
        $hotelId = session()->get('active_hotel_id');
        if (!$hotelId) {
            $firstHotel = Hotel::where('owner_id', $ownerId)->active()->first();
            if ($firstHotel) {
                $hotelId = $firstHotel->id;
                session()->put('active_hotel_id', $hotelId);
            }
        }

        $activeHotel = $hotelId ? Hotel::find($hotelId) : null;
        $t = $this->getTrans();
        $currentLang = $this->getLang();
        
        $hotels = Hotel::where('owner_id', $ownerId)->active()->get(['id', 'name', 'business_type']);

        return view('owner.pwa.dashboard', compact('pageTitle', 'owner', 'activeHotel', 'hotels', 't', 'currentLang'));
    }

    public function housekeeping(Request $request)
    {
        $owner = authOwner();
        if (!$owner) {
            $notify[] = ['error', 'Session expired. Please log in again.'];
            return to_route('owner.login')->withNotify($notify);
        }

        $ownerId = ($owner->parent_id > 0) ? $owner->parent_id : $owner->id;
        $hotelId = session()->get('active_hotel_id');
        if (!$hotelId) {
            $firstHotel = Hotel::where('owner_id', $ownerId)->active()->first();
            if ($firstHotel) {
                $hotelId = $firstHotel->id;
                session()->put('active_hotel_id', $hotelId);
            }
        }

        $activeHotel = $hotelId ? Hotel::find($hotelId) : null;
        $t = $this->getTrans();
        $currentLang = $this->getLang();

        if (!$activeHotel) {
            $notify[] = ['error', 'Select property first'];
            return to_route('owner.pwa.dashboard')->withNotify($notify);
        }

        // Fetch rooms for this property
        $rooms = Room::where('hotel_id', $hotelId)->orderBy('room_number')->get();

        // Tasks assigned to this staff member or all tasks if parent owner
        $taskQuery = HousekeepingTask::where('hotel_id', $hotelId)->with('room');
        if ($owner->parent_id > 0) {
            $taskQuery->where('assigned_staff_id', $owner->id);
        }
        $tasks = $taskQuery->orderByDesc('id')->get();

        // Stats
        $cleanCount = $rooms->where('cleanliness_status', 'clean')->count();
        $dirtyCount = $rooms->where('cleanliness_status', 'dirty')->count();
        $cleaningCount = $rooms->where('cleanliness_status', 'cleaning')->count();

        return view('owner.pwa.housekeeping', compact('rooms', 'tasks', 'cleanCount', 'dirtyCount', 'cleaningCount', 'activeHotel', 't', 'currentLang'));
    }

    public function updateRoomStatus(Request $request, $id)
    {
        $request->validate([
            'cleanliness_status' => 'required|in:clean,dirty,cleaning'
        ]);

        $room = Room::where('hotel_id', session()->get('active_hotel_id'))->findOrFail($id);
        $room->cleanliness_status = $request->cleanliness_status;
        $room->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'cleanliness_status' => $room->cleanliness_status]);
        }

        $notify[] = ['success', 'Room status updated successfully'];
        return back()->withNotify($notify);
    }

    public function updateTaskStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $task = HousekeepingTask::findOrFail($id);
        $task->status = $request->status;
        // S5: completed_at exists on housekeeping_tasks — stamp it when
        // the task completes (AdminDashboard reads it for staff stats).
        $task->completed_at = $request->status === 'completed' ? now() : null;
        $task->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'status' => $task->status]);
        }

        $notify[] = ['success', 'Task status updated'];
        return back()->withNotify($notify);
    }

    public function toggleChecklistItem($taskId, $itemId)
    {
        $cl = \App\Models\HousekeepingTaskChecklist::where('housekeeping_task_id', $taskId)
            ->where('checklist_item_id', $itemId)
            ->firstOrFail();

        $cl->is_completed = !$cl->is_completed;
        $cl->save();

        return response()->json(['success' => true, 'is_completed' => (int) $cl->is_completed]);
    }

    public function waiter()
    {
        $owner = authOwner();
        $hotelId = session()->get('active_hotel_id');
        $activeHotel = Hotel::find($hotelId);
        $t = $this->getTrans();
        $currentLang = $this->getLang();

        $tables = RestaurantTable::where('owner_id', $owner->parent_id ?: $owner->id)->get();
        $categories = RestaurantCategory::where('owner_id', $owner->parent_id ?: $owner->id)->orderBy('name')->get();

        $orders = RestaurantOrder::where('owner_id', $owner->parent_id ?: $owner->id)
            ->with(['items.item', 'table'])
            ->orderByDesc('id')
            ->take(15)
            ->get();

        $barOrders = BarOrder::where('owner_id', $owner->parent_id ?: $owner->id)
            ->with('items')
            ->orderByDesc('id')
            ->take(15)
            ->get();

        return view('owner.pwa.waiter', compact('tables', 'categories', 'orders', 'barOrders', 'activeHotel', 't', 'currentLang'));
    }

    public function getRestaurantItems($categoryId)
    {
        $owner = authOwner();
        $query = RestaurantItem::where('owner_id', $owner->parent_id ?: $owner->id);
        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }
        $items = $query->with('variants')->get();
        return response()->json(['success' => true, 'items' => $items]);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'table_id' => 'required|integer',
            'order_type' => 'required|in:fnb,bar',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.variant_id' => 'nullable|integer'
        ]);

        $owner = authOwner();
        $parentOwnerId = $owner->parent_id ?: $owner->id;
        $hotelSetting = \App\Models\Owner::where('id', $parentOwnerId)->with('hotelSetting')->first()?->hotelSetting;
        $t = $this->getTrans();

        if ($request->order_type === 'fnb') {
            $order = new RestaurantOrder();
            $order->owner_id = $parentOwnerId;
            $order->vendor_id = $parentOwnerId;
            $order->hotel_id = session()->get('active_hotel_id');
            $order->outlet_id = session()->get('active_outlet_id');
            $order->mode = 'dine_in';
            $order->table_id = $request->table_id;
            $order->status = 'open';
            $order->subtotal = 0;
            $order->tax_total = 0;
            $order->grand_total = 0;
            $order->paid_amount = 0;
            
            // Try saving and handle primary key collision safely
            try {
                $order->save();
            } catch (\Illuminate\Database\QueryException $qe) {
                if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                    $nextId = (int) \Illuminate\Support\Facades\DB::table('restaurant_orders')->max('id') + 1;
                    $order->id = $nextId > 0 ? $nextId : 1;
                    $order->save();
                } else {
                    throw $qe;
                }
            }

            $totalAmount = 0;
            foreach ($request->items as $itemData) {
                $item = RestaurantItem::find($itemData['id']);
                if ($item) {
                    $price = $item->price;
                    $variantId = null;
                    if (isset($itemData['variant_id']) && $itemData['variant_id']) {
                        $variant = \App\Models\Restaurant\RestaurantItemVariant::find($itemData['variant_id']);
                        if ($variant) {
                            $price = $variant->price;
                            $variantId = $variant->id;
                        }
                    }
                    $lineTotal = $price * $itemData['qty'];
                    
                    try {
                        $order->items()->create([
                            'item_id' => $item->id,
                            'variant_id' => $variantId,
                            'qty' => $itemData['qty'],
                            'price' => $price,
                            'total' => $lineTotal
                        ]);
                    } catch (\Illuminate\Database\QueryException $qe) {
                        if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                            $nextLineId = (int) \Illuminate\Support\Facades\DB::table('restaurant_order_items')->max('id') + 1;
                            \Illuminate\Support\Facades\DB::table('restaurant_order_items')->insert([
                                'id' => $nextLineId > 0 ? $nextLineId : 1,
                                'order_id' => $order->id,
                                'item_id' => $item->id,
                                'variant_id' => $variantId,
                                'qty' => $itemData['qty'],
                                'price' => $price,
                                'total' => $lineTotal,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        } else {
                            throw $qe;
                        }
                    }
                    $totalAmount += $lineTotal;
                }
            }

            $gstRate = \App\Lib\TaxHelper::computeFnbGstRate($hotelSetting, 5.0);
            $taxAmount = ($totalAmount * $gstRate) / 100;
            $splits = \App\Lib\TaxHelper::computeGstSplit($totalAmount, $gstRate, 'intra');

            $order->subtotal = $totalAmount;
            $order->tax_total = $taxAmount;
            $order->cgst_amount = $splits['cgst'];
            $order->sgst_amount = $splits['sgst'];
            $order->grand_total = $totalAmount + $taxAmount;
            $order->hsn_code = '996331';
            $order->save();

            $table = RestaurantTable::find($request->table_id);
            if ($table) {
                $table->is_occupied = true;
                $table->save();
            }

            // Notify Chef
            try {
                $notificationService = new \App\Services\NotificationService();
                $notificationService->notifyRestaurant(
                    $parentOwnerId,
                    'New PWA KOT - F&B Order',
                    "Order #" . $order->order_number . " has been placed. Please prepare the items."
                );
            } catch (\Exception $e) {
                \Log::error("Failed to notify chef of PWA KOT: " . $e->getMessage());
            }

        } else {
            $order = new BarOrder();
            $order->owner_id = $parentOwnerId;
            $order->hotel_id = session()->get('active_hotel_id');
            $order->order_number = getTrx(8);
            $order->table_no = RestaurantTable::find($request->table_id)->name ?? $request->table_id;
            $order->status = 'pending';
            $order->payment_status = 'pending';
            $order->save();

            $subtotal = 0;
            $gstTaxableAmount = 0;
            $vatTaxableAmount = 0;

            foreach ($request->items as $cartItem) {
                $item = \App\Models\BarItem::find($cartItem['id']);
                if ($item) {
                    $variantName = '';
                    $itemPrice = $item->price;
                    if (isset($cartItem['variant_id']) && $cartItem['variant_id']) {
                        $variant = \App\Models\Bar\BarVariant::find($cartItem['variant_id']);
                        if ($variant) {
                            $variantName = ' - ' . $variant->name;
                            $itemPrice = $variant->price;
                        }
                    }
                    $lineTotal = $itemPrice * $cartItem['qty'];
                    $subtotal += $lineTotal;

                    if ($item->is_alcohol) {
                        $vatTaxableAmount += $lineTotal;
                    } else {
                        $gstTaxableAmount += $lineTotal;
                    }

                    \App\Models\BarOrderItem::create([
                        'bar_order_id' => $order->id,
                        'bar_item_id' => $item->id,
                        'name' => $item->name . $variantName,
                        'qty' => $cartItem['qty'],
                        'unit_price' => $itemPrice,
                        'total_price' => $lineTotal
                    ]);
                }
            }

            $vatPercent = 20.0;
            $gstRate = 18.0;
            $gstAmount = ($gstTaxableAmount * $gstRate) / 100;
            $splits = \App\Lib\TaxHelper::computeGstSplit($gstTaxableAmount, $gstRate, 'intra');
            $vatAmount = ($vatTaxableAmount * $vatPercent) / 100;

            $order->subtotal = $subtotal;
            // No tax_amount column on bar_orders — the GST amount lives in `tax`
            // (same root cause as E2E H5; see Api BarOrderController).
            if (\Illuminate\Support\Facades\Schema::hasColumn('bar_orders', 'tax')) {
                $order->tax = $gstAmount;
            }
            $order->cgst_amount = $splits['cgst'];
            $order->sgst_amount = $splits['sgst'];
            $order->vat_amount = $vatAmount;
            $order->vat_percent = $vatPercent;
            $order->total_amount = $subtotal + $gstAmount + $vatAmount;
            $order->hsn_code = '996331';
            $order->save();

            // Notify Chef
            try {
                $notificationService = new \App\Services\NotificationService();
                $notificationService->notifyRestaurant(
                    $parentOwnerId,
                    'New PWA KOT - Bar Order',
                    "Order #" . $order->order_number . " has been placed. Please prepare the items."
                );
            } catch (\Exception $e) {
                \Log::error("Failed to notify chef of PWA KOT: " . $e->getMessage());
            }
        }

        return response()->json(['success' => true, 'message' => $t['order_placed']]);
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'order_type' => 'required|in:fnb,bar',
            'status' => 'required|string'
        ]);

        if ($request->order_type === 'fnb') {
            $order = RestaurantOrder::findOrFail($id);
            $order->status = $request->status;
            if ($request->status === 'served') {
                $order->served_at = now();
            }
            $order->save();

            if ($request->status === 'served' && $order->table_id) {
                $table = RestaurantTable::find($order->table_id);
                if ($table) {
                    $table->is_occupied = false;
                    $table->save();
                }
            }
        } else {
            $order = BarOrder::findOrFail($id);
            $order->status = $request->status;
            $order->save();
        }

        return response()->json(['success' => true]);
    }

    public function manifest()
    {
        $manifest = [
            'name' => 'Ground Staff Ground App',
            'short_name' => 'Staff App',
            'description' => 'ground staff mobile app for housekeepers and waiters',
            'start_url' => route('owner.pwa.dashboard'),
            'display' => 'standalone',
            'background_color' => '#111827',
            'theme_color' => '#f59e0b',
            'orientation' => 'portrait',
            'icons' => [
                [
                    'src' => asset('assets/images/logoIcon/favicon.png'),
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'any maskable'
                ]
            ]
        ];
        return response()->json($manifest);
    }

    public function serviceWorker()
    {
        $content = "
const CACHE_NAME = 'ground-staff-pwa-v1';
const ASSETS = [
    '/owner/pwa/dashboard',
    '/assets/global/css/bootstrap.min.css',
    '/assets/global/css/all.min.css',
    '/assets/global/css/line-awesome.min.css'
];

self.addEventListener('install', (e) => {
    e.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(ASSETS);
        })
    );
});

self.addEventListener('fetch', (e) => {
    e.respondWith(
        caches.match(e.request).then((cachedResponse) => {
            return cachedResponse || fetch(e.request).catch(() => {
                if (e.request.mode === 'navigate') {
                    return caches.match('/owner/pwa/dashboard');
                }
            });
        })
    );
});
";
        return response($content)->header('Content-Type', 'application/javascript');
    }
}
