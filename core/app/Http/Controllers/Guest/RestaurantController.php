<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Mail;
use App\Models\Guest;

class RestaurantController extends Controller
{
    protected $razorpay;

    public function __construct()
    {
        $key = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));
        $this->razorpay = new Api($key, $secret);
    }

    public function catalog()
    {
        $setting = session()->get('hotelSetting');
        if ($setting && property_exists($setting, 'guest_restaurant_enabled') && !$setting->guest_restaurant_enabled) {
            return response()->json(['error' => 'Restaurant disabled'], 403);
        }
        $categories = RestaurantCategory::currentOwner()->orderBy('name')->get(['id','name']);
        $items = RestaurantItem::currentOwner()->where('is_active', true)->orderBy('name')->get(['id','name','price','category_id']);
        return response()->json(['success' => true, 'categories' => $categories, 'items' => $items]);
    }

    public function cartGet()
    {
        $setting = session()->get('hotelSetting');
        if ($setting && property_exists($setting, 'guest_restaurant_enabled') && !$setting->guest_restaurant_enabled) {
            return response()->json(['error' => 'Restaurant disabled'], 403);
        }
        $cart = session()->get('guest_restaurant_cart', []);
        $total = 0;
        foreach ($cart as $line) { $total += ((float)$line['price']) * ((int)$line['qty']); }
        return response()->json(['success' => true, 'cart' => array_values($cart), 'total' => (float)$total]);
    }

    public function cartAdd(Request $request)
    {
        $setting = session()->get('hotelSetting');
        if ($setting && property_exists($setting, 'guest_restaurant_enabled') && !$setting->guest_restaurant_enabled) {
            return response()->json(['error' => 'Restaurant disabled'], 403);
        }
        if (!session()->get('guest_active_booking_id')) {
            $request->validate(['booking_number' => 'nullable|string']);
            if (!$this->resolveActiveBooking($request->booking_number)) {
                return response()->json(['error' => 'Active booking required'], 403);
            }
        }
        $request->validate([
            'item_id' => 'required|integer|exists:restaurant_items,id',
            'qty' => 'required|integer|min:1',
        ]);
        $item = RestaurantItem::currentOwner()->findOrFail($request->item_id);
        $cart = session()->get('guest_restaurant_cart', []);
        if (isset($cart[$item->id])) {
            $cart[$item->id]['qty'] += (int)$request->qty;
        } else {
            $cart[$item->id] = ['id' => $item->id, 'name' => $item->name, 'price' => (float)$item->price, 'qty' => (int)$request->qty];
        }
        session()->put('guest_restaurant_cart', $cart);
        return $this->cartGet();
    }

    public function cartRemove(Request $request)
    {
        $request->validate(['item_id' => 'required|integer']);
        $cart = session()->get('guest_restaurant_cart', []);
        unset($cart[$request->item_id]);
        session()->put('guest_restaurant_cart', $cart);
        return $this->cartGet();
    }

    public function cartClear()
    {
        session()->forget('guest_restaurant_cart');
        return response()->json(['success' => true]);
    }

    public function createOrder(Request $request)
    {
        $setting = session()->get('hotelSetting');
        if ($setting && property_exists($setting, 'guest_restaurant_enabled') && !$setting->guest_restaurant_enabled) {
            return response()->json(['error' => 'Restaurant disabled'], 403);
        }
        if (!session()->get('guest_active_booking_id')) {
            $request->validate(['booking_number' => 'nullable|string']);
            if (!$this->resolveActiveBooking($request->booking_number)) {
                return response()->json(['error' => 'Active booking required'], 403);
            }
        }
        $cart = session()->get('guest_restaurant_cart', []);
        if (!$cart || count($cart) === 0) {
            return response()->json(['error' => 'Cart is empty'], 422);
        }

        DB::beginTransaction();
        try {
            $order = new RestaurantOrder();
            if (\Illuminate\Support\Facades\Schema::hasColumn($order->getTable(), 'owner_id')) {
                $order->owner_id = getOwnerParentId();
            }
            $order->vendor_id = getOwnerParentId();
            if (\Illuminate\Support\Facades\Schema::hasColumn($order->getTable(), 'booking_id') && session()->get('guest_active_booking_id')) {
                $order->booking_id = (int) session()->get('guest_active_booking_id');
            }
            $order->mode = 'takeaway';
            $order->charge_to_room = false;
            $order->payment_method = 'online';
            // Group 10 (W45): mirror the POS order (PosController):
            // a guest order goes straight to the kitchen, and it carries
            // F&B GST. The old code left status 'open' with NO tax, so
            // the order never appeared on the KDS and the guest was
            // charged (and the vendor taxed) on a tax-free total.
            $order->status = 'in_kitchen';
            $order->kitchen_status = 'received';
            $order->in_kitchen_at = now();
            $order->subtotal = 0;
            $order->tax_total = 0;
            $order->grand_total = 0;
            $order->paid_amount = 0;
            $order->save();

            $total = 0;
            foreach ($cart as $line) {
                $lineTotal = (float)$line['price'] * (int)$line['qty'];
                $order->items()->create([
                    'item_id' => $line['id'],
                    'qty' => (int)$line['qty'],
                    'price' => (float)$line['price'],
                    'total' => $lineTotal,
                ]);
                $total += $lineTotal;
            }

            $hotelSetting = $setting;
            if (!$hotelSetting) {
                $parentOwner = \App\Models\Owner::where('id', getOwnerParentId())->with('hotelSetting')->first();
                $hotelSetting = $parentOwner ? $parentOwner->hotelSetting : null;
            }
            $gstRate = \App\Lib\TaxHelper::computeFnbGstRate($hotelSetting, 5.0);
            $taxAmount = ($total * $gstRate) / 100;
            $splits = \App\Lib\TaxHelper::computeGstSplit($total, $gstRate, 'intra');

            $order->subtotal = $total;
            $order->tax_total = $taxAmount;
            $order->cgst_amount = $splits['cgst'];
            $order->sgst_amount = $splits['sgst'];
            $order->igst_amount = 0;
            $order->grand_total = $total + $taxAmount;
            $order->save();

            DB::commit();

            // Notify Chef/Kitchen of new restaurant KOT
            try {
                $notificationService = new \App\Services\NotificationService();
                $notificationService->notifyRestaurant(
                    $order->vendor_id ?? $order->owner_id,
                    'New Kitchen Order Ticket (KOT)',
                    "Order #" . $order->order_number . " has been placed. Please prepare the items."
                );
            } catch (\Exception $e) {
                \Log::error("Failed to send KOT notification: " . $e->getMessage());
            }

            // Notify Guest of new restaurant order
            try {
                $booking = \App\Models\Booking::with('user', 'guest')->find(session()->get('guest_active_booking_id'));
                $recipient = $booking ? ($booking->user ?? $booking->guest) : null;
                if ($recipient) {
                    notify($recipient, 'DEFAULT', [
                        'subject' => 'New Restaurant Order Placed',
                        'message' => 'Your restaurant order #' . $order->order_number . ' has been placed successfully for a total of ' . showAmount($order->grand_total) . '.'
                    ], ['whatsapp'], false);
                }
            } catch (\Exception $e) {
                \Log::error("Failed to send guest restaurant order notification: " . $e->getMessage());
            }

            session()->push('guest_restaurant_orders', $order->id);
            session()->forget('guest_restaurant_cart');
            return response()->json(['success' => true, 'order_id' => $order->id]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['error' => 'Unable to create order'], 500);
        }
    }

    public function setBookingContext(Request $request)
    {
        $request->validate(['booking_number' => 'required|string']);
        $booking = \App\Models\Booking::currentOwner()->active()->where('booking_number', $request->booking_number)->first();
        if (!$booking) {
            return response()->json(['error' => 'Booking not found or inactive'], 404);
        }
        session()->put('guest_active_booking_id', $booking->id);
        session()->put('guest_active_booking_number', $booking->booking_number);
        return response()->json(['success' => true]);
    }

    protected function resolveActiveBooking($bookingNumber = null)
    {
        $bookingId = session()->get('guest_active_booking_id');
        if ($bookingId) {
            $exists = \App\Models\Booking::currentOwner()->active()->where('id', $bookingId)->exists();
            if ($exists) { return true; }
            session()->forget('guest_active_booking_id');
        }
        if ($bookingNumber) {
            $booking = \App\Models\Booking::currentOwner()->active()->where('booking_number', $bookingNumber)->first();
            if ($booking) {
                session()->put('guest_active_booking_id', $booking->id);
                session()->put('guest_active_booking_number', $booking->booking_number);
                return true;
            }
        }
        return false;
    }

    public function initiatePayment(Request $request)
    {
        $request->validate(['order_id' => 'required|exists:restaurant_orders,id']);
        $order = RestaurantOrder::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })->findOrFail($request->order_id);
        $due = (float)$order->grand_total - (float)$order->paid_amount;
        if ($due <= 0) { return response()->json(['error' => 'No payment due'], 400); }

        $vendorId = $order->vendor_id ?: ($order->owner_id ?: getOwnerParentId());
        $vendor = \App\Models\Owner::find($vendorId);
        $verify = app(\App\Services\RazorpayVerifyService::class);
        try {
            $splitResult = $verify->createOrderWithSplit([
                'receipt' => 'restaurant_' . $order->id . '_' . time(),
                'amount' => (int) round($due * 100),
                'currency' => 'INR',
                'notes' => ['restaurant_order_id' => $order->id],
            ], $vendor, (float) $due, $order->id, $this->razorpay, (int) ($order->outlet_id ?? 0) ?: (function_exists('getCurrentOutletId') ? getCurrentOutletId() : null));
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['error' => 'Payment gateway could not attach the vendor split. Please ask the vendor to fix their linked Razorpay account and try again.'], 502);
        }

        $rzpOrderId = $splitResult['order_id'];

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'rzp_order_id' => $rzpOrderId,
            'amount' => $due,
            'currency' => 'INR',
            'split_attached' => $splitResult['split_attached'],
            'razorpay_key' => config('razorpay.key', env('RAZORPAY_KEY')),
            'redirect_url' => route('guest.restaurant.payment.confirm', ['order_id' => $order->id, 'rzp' => $rzpOrderId])
        ]);
    }

    public function confirmPayment($orderId, $rzp)
    {
        $order = RestaurantOrder::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })->findOrFail($orderId);
        $due = (float)$order->grand_total - (float)$order->paid_amount;
        if ($due <= 0) { return response()->json(['error' => 'No payment due'], 400); }
        // Group 2 (FA-416/PAY-20): the order id in the URL must be an order
        // our server created for THIS restaurant order, for this due. A
        // client-supplied id for another order (or a minted cheap order) is
        // rejected before any checkout data is handed out.
        try {
            $fetched = app(\App\Services\RazorpayVerifyService::class)->fetchOrder($rzp);
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['error' => 'Could not validate the order'], 400);
        }
        if (!str_starts_with((string) ($fetched['receipt'] ?? ''), 'restaurant_' . $order->id . '_')
            || (int) ($fetched['amount'] ?? -1) !== (int) round($due * 100)) {
            return response()->json(['error' => 'Order does not match this restaurant order'], 422);
        }
        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'rzp_order_id' => $rzp,
            'amount' => $due,
            'currency' => 'INR',
            'razorpay_key' => config('razorpay.key', env('RAZORPAY_KEY')),
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:restaurant_orders,id',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);
        $order = RestaurantOrder::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })->findOrFail($request->order_id);
        // Group 2 (FA-053/PAY-21, FA-061/X1, FA-062/X2, X3): the old code
        // verified the signature alone and credited the full server-side
        // due. Now the payment is fetched from Razorpay, must be captured,
        // must belong to an order our server created for THIS restaurant
        // order (receipt "restaurant_{id}_..."), and exactly the confirmed
        // amount is credited, once.
        $due = (float)$order->grand_total - (float)$order->paid_amount;
        if ($due <= 0) { return response()->json(['error' => 'No payment due'], 400); }
        if (\App\Models\Restaurant\RestaurantOrderPayment::where('order_id', $order->id)
            ->where('reference', $request->razorpay_payment_id)->exists()) {
            return response()->json(['error' => 'This payment has already been processed'], 422);
        }
        try {
            $confirmed = app(\App\Services\RazorpayVerifyService::class)->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round($due * 100),
                ['restaurant_' . $order->id . '_'],
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
        $amount = $confirmed['amount'];
        DB::transaction(function() use ($order, $request, $amount) {
            \App\Models\Restaurant\RestaurantOrderPayment::create([
                'vendor_id' => getOwnerParentId(),
                'order_id' => $order->id,
                'method' => 'razorpay',
                'amount' => $amount,
                'reference' => $request->razorpay_payment_id,
            ]);

            $paid = (float) $order->paid_amount + (float) $amount;
            $order->paid_amount = $paid;
            if ($paid >= (float) $order->grand_total) {
                $order->status = 'paid';
                $order->paid_at = now();
            } else {
                if ($order->status === 'open') {
                    $order->status = 'billed';
                    $order->billed_at = now();
                }
            }
            $order->save();
        });
        $this->sendReceiptEmailIfAvailable($order);

        // Group 2 & Issue 2/6: sync transfer execution proof from Razorpay
        app(\App\Services\RazorpayVerifyService::class)->syncPaymentTransfers(
            $request->razorpay_payment_id,
            $order->id,
            null,
            $this->razorpay
        );

        return response()->json(['success' => true]);
    }

    public function chargeToRoom(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:restaurant_orders,id',
            'booking_number' => 'required|string',
        ]);
        $order = RestaurantOrder::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })->findOrFail($request->order_id);

        $due = (float)$order->grand_total - (float)$order->paid_amount;
        if ($due <= 0) { return response()->json(['error' => 'No payment due'], 400); }

        $booking = \App\Models\Booking::currentOwner()->active()->where('booking_number', $request->booking_number)->first();
        if (!$booking) { return response()->json(['error' => 'Booking not found'], 404); }

        DB::transaction(function() use ($order, $booking, $due) {
            \App\Models\Restaurant\RestaurantOrderPayment::create([
                'vendor_id' => getOwnerParentId(),
                'order_id' => $order->id,
                'method' => 'room',
                'amount' => $due,
                'reference' => $booking->booking_number,
            ]);

            $order->booking_id = $booking->id;
            $order->charge_to_room = true;
            $paid = (float) $order->paid_amount + (float) $due;
            $order->paid_amount = $paid;
            if ($paid >= (float) $order->grand_total) {
                $order->status = 'paid';
                $order->paid_at = now();
            } else {
                if ($order->status === 'open') {
                    $order->status = 'billed';
                    $order->billed_at = now();
                }
            }
            $order->save();

            if (\Illuminate\Support\Facades\Schema::hasTable('booking_restaurant_charges')) {
                \Illuminate\Support\Facades\DB::table('booking_restaurant_charges')->insert([
                    'vendor_id' => getOwnerParentId(),
                    'booking_id' => $booking->id,
                    'room_no_snapshot' => $order->room_no_snapshot,
                    'guest_name_snapshot' => $order->guest_name_snapshot,
                    'order_id' => $order->id,
                    'amount' => $due,
                    'description' => 'Restaurant guest order (room charge)',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
        $this->sendReceiptEmailIfAvailable($order);
        return response()->json(['success' => true]);
    }

    public function receipt($id)
    {
        $order = RestaurantOrder::with('items','payments')->where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })->findOrFail($id);
        $general = gs();
        return view('Template::guest.restaurant_receipt', compact('order','general'));
    }

    public function orders()
    {
        return view('Template::guest.restaurant_orders', ['pageTitle' => 'My Orders']);
    }

    public function ordersData()
    {
        $ids = array_values((array) session()->get('guest_restaurant_orders', []));
        if (!$ids || count($ids) === 0) {
            return response()->json(['success' => true, 'orders' => []]);
        }
        $orders = RestaurantOrder::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })->whereIn('id', $ids)->orderByDesc('id')->get(['id','grand_total','paid_amount','status','created_at']);
        return response()->json(['success' => true, 'orders' => $orders]);
    }

    public function orderSummary($id)
    {
        $order = RestaurantOrder::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })->findOrFail($id);
        return response()->json([
            'success' => true,
            'order' => [
                'id' => $order->id,
                'status' => $order->status,
                'grand_total' => (float)$order->grand_total,
                'paid_amount' => (float)$order->paid_amount,
                'due' => max(0, (float)$order->grand_total - (float)$order->paid_amount),
                'updated_at' => $order->updated_at,
            ]
        ]);
    }

    public function reorder($id)
    {
        if (!session()->get('guest_active_booking_id')) {
            if (!$this->resolveActiveBooking(session()->get('guest_active_booking_number'))) {
                return response()->json(['error' => 'Active booking required'], 403);
            }
        }
        $order = RestaurantOrder::with('items')->where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })->findOrFail($id);
        $cart = [];
        foreach ($order->items as $line) {
            $item = RestaurantItem::currentOwner()->find($line->item_id);
            $cart[$line->item_id] = [
                'id' => $line->item_id,
                'name' => $item?->name ?: ('#' . $line->item_id),
                'price' => (float)($item?->price ?? $line->price),
                'qty' => (int)$line->qty,
            ];
        }
        session()->put('guest_restaurant_cart', $cart);
        return response()->json(['success' => true, 'redirect_url' => url('/restaurant/menu')]);
    }

    /**
     * Group 10 (W50): the old version created a Guest row from
     * unauthenticated request input — anyone could mint Guest rows and
     * attach any email/mobile to orders. The identity is now only a
     * label on the caller's OWN session orders (name/email/mobile for
     * the receipt): no Guest row is ever created here, and the orders
     * touched are strictly the ones in this session.
     */
    public function saveIdentity(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:120',
            'email' => 'nullable|email',
            'mobile' => 'nullable|string|max:40',
        ]);
        $ids = array_values((array) session()->get('guest_restaurant_orders', []));
        if (!$ids || count($ids) === 0) {
            return response()->json(['error' => 'No orders found in session'], 404);
        }
        RestaurantOrder::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })->whereIn('id', $ids)->update([
                'guest_name' => $request->name,
                'guest_email' => $request->email,
                'guest_mobile' => $request->mobile,
            ]);
        if ($request->email) {
            foreach ($ids as $oid) {
                $order = RestaurantOrder::find($oid);
                if ($order) { $this->sendReceiptEmailIfAvailable($order, $request->email); }
            }
        }
        return response()->json(['success' => true]);
    }

    /**
     * Group 10 (W50): the old version listed ANY guest's orders by an
     * email supplied in the request — an enumeration hole. The email
     * must now be provable: it has to match the signed-in guest, the
     * guest on this session's active booking, or an email already
     * saved on this session's orders. Anything else returns an empty
     * list (no existence leak).
     */
    public function ordersByIdentity(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $email = strtolower($request->email);

        $allowed = [];
        $authGuest = auth('guest')->user();
        if ($authGuest && $authGuest->email) {
            $allowed[] = strtolower($authGuest->email);
        }
        $bookingId = session()->get('guest_active_booking_id');
        if ($bookingId) {
            $booking = \App\Models\Booking::with('user', 'guest')->find($bookingId);
            if ($booking) {
                $bookingEmail = $booking->guest?->email ?? $booking->user?->email;
                if ($bookingEmail) {
                    $allowed[] = strtolower($bookingEmail);
                }
            }
        }
        $sessionOrderEmails = RestaurantOrder::whereIn('id', (array) session()->get('guest_restaurant_orders', []))
            ->whereNotNull('guest_email')
            ->pluck('guest_email')
            ->map(fn ($e) => strtolower($e))
            ->all();
        $allowed = array_merge($allowed, $sessionOrderEmails);

        if (!in_array($email, $allowed, true)) {
            return response()->json(['success' => true, 'orders' => []]);
        }

        $orders = RestaurantOrder::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })->where('guest_email', $request->email)->orderByDesc('id')->get(['id','grand_total','paid_amount','status','created_at']);
        return response()->json(['success' => true, 'orders' => $orders]);
    }

    protected function sendReceiptEmailIfAvailable(RestaurantOrder $order, $overrideEmail = null)
    {
        $email = $overrideEmail ?: $order->guest_email;
        if (!$email) return;
        $link = route('guest.restaurant.order.receipt', ['id' => $order->id]);
        try { Mail::raw('Your restaurant receipt: ' . $link, function($m) use ($email){ $m->to($email)->subject('Restaurant Receipt'); }); } catch (\Throwable $e) {}
    }
}
