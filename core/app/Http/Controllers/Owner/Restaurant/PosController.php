<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantTable;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\Restaurant\RestaurantInventoryMovement;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

class PosController extends Controller
{
    protected $razorpay;

    public function __construct()
    {
        $key = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));
        $this->razorpay = new Api($key, $secret);
    }
    public function index()
    {
        $pageTitle = 'POS System';
        $categories = RestaurantCategory::currentOwner()->orderBy('name')->get();
        $foodItems = RestaurantItem::currentOwner()->with(['group', 'variants'])->where('is_active', true)->orderBy('name')->get();
        $tables = RestaurantTable::forCurrentVendor()
            ->where('is_active', true)
            // Numeric-aware ordering: if the last token is a number, sort by it, otherwise fall back to name
            ->orderByRaw("CASE WHEN name REGEXP '.*[0-9]$' THEN CAST(SUBSTRING_INDEX(name, ' ', -1) AS UNSIGNED) ELSE 999999 END")
            ->orderBy('name')
            ->get();
        $bookings = Booking::currentOwner()->active()
            ->with(['user:id,firstname,lastname', 'guest:id,name', 'activeBookedRooms.room:id,room_number'])
            ->orderByDesc('id')
            ->take(100)
            ->get(['id', 'user_id', 'guest_id', 'check_in']);
        $general = gs();
        return view('owner.restaurant.pos.index', compact('pageTitle', 'categories', 'foodItems', 'tables', 'bookings', 'general'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'mode' => 'required|in:dine_in,takeaway,room_delivery',
            'guest_type' => 'required|in:new,hotel_guest',
            'table_id' => 'required_if:mode,dine_in|nullable|exists:restaurant_tables,id',
            'booking_id' => 'nullable|exists:bookings,id',
            'charge_to_room' => 'nullable|boolean',
            'guest_name' => 'nullable|string|max:120',
            'payment_method' => 'required_if:guest_type,new|nullable|in:cash,online',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:restaurant_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.variant_id' => 'nullable|exists:restaurant_item_variants,id',
            'customer_gstin' => 'nullable|string|max:15',
        ]);

        try {
            DB::beginTransaction();

            $order = new RestaurantOrder();
            $order->vendor_id = getOwnerParentId();
            if (\Illuminate\Support\Facades\Schema::hasColumn($order->getTable(), 'owner_id')) {
                $order->owner_id = getOwnerParentId();
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($order->getTable(), 'outlet_id')) {
                $order->outlet_id = getCurrentOutletId() ?: null;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($order->getTable(), 'hotel_id')) { $order->hotel_id = getCurrentHotelId(); }
            $order->mode = $request->mode;
            $order->table_id = $request->mode === 'dine_in' ? $request->table_id : null;

            if ($request->guest_type === 'hotel_guest') {
                if (!$request->booking_id) {
                    return response()->json(['message' => 'Select booking for hotel guest'], 422);
                }
                $booking = Booking::currentOwner()->active()->with(['user:id,firstname,lastname', 'guest:id,name', 'activeBookedRooms.room:id,room_number'])->find($request->booking_id);
                if (!$booking) {
                    return response()->json(['message' => 'Booking not found or inactive'], 422);
                }
                $order->booking_id = $booking->id;
                $order->room_no_snapshot = $booking->activeBookedRooms->first()?->room?->room_number;
                $order->guest_name_snapshot = $booking->guest->name ?? trim(($booking->user->firstname ?? '') . ' ' . ($booking->user->lastname ?? '')) ?: null;
                $order->charge_to_room = (bool) $request->charge_to_room;
                $order->payment_method = $request->charge_to_room ? null : $request->payment_method;
            } else {
                $order->guest_name_snapshot = $request->guest_name;
                $order->charge_to_room = false;
                $order->payment_method = $request->payment_method;
            }

            $order->subtotal = 0;
            $order->tax_total = 0;
            $order->discount_total = 0;
            $order->grand_total = 0;
            $order->paid_amount = 0;
            try {
                $order->save();
            } catch (\Illuminate\Database\QueryException $qe) {
                if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                    $nextId = (int) DB::table('restaurant_orders')->max('id') + 1;
                    $order->id = $nextId > 0 ? $nextId : 1;
                    $order->save();
                } else {
                    throw $qe;
                }
            }

            $totalAmount = 0;
            foreach ($request->items as $itemData) {
                $item = RestaurantItem::currentOwner()->find($itemData['id']);
                if (!$item) {
                    continue;
                }
                
                $price = $item->price;
                $variantId = null;

                if (isset($itemData['variant_id']) && $itemData['variant_id']) {
                    $variant = \App\Models\Restaurant\RestaurantItemVariant::find($itemData['variant_id']);
                    if ($variant && $variant->item_id == $item->id) {
                        $price = $variant->price;
                        $variantId = $variant->id;
                    }
                }

                $lineTotal = (float) $price * (int) $itemData['quantity'];
                try {
                    $order->items()->create([
                        'item_id' => $item->id,
                        'variant_id' => $variantId,
                        'qty' => (int) $itemData['quantity'],
                        'price' => $price,
                        'total' => $lineTotal,
                    ]);
                } catch (\Illuminate\Database\QueryException $qe) {
                    if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                        $nextLineId = (int) DB::table('restaurant_order_items')->max('id') + 1;
                        DB::table('restaurant_order_items')->insert([
                            'id' => $nextLineId > 0 ? $nextLineId : 1,
                            'order_id' => $order->id,
                            'item_id' => $item->id,
                            'variant_id' => $variantId,
                            'qty' => (int) $itemData['quantity'],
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

            $parentOwnerId = getOwnerParentId();
            $parentOwner = \App\Models\Owner::where('id', $parentOwnerId)->with('hotelSetting')->first();
            $hotelSetting = $parentOwner ? $parentOwner->hotelSetting : null;
            
            $gstRate = \App\Lib\TaxHelper::computeFnbGstRate($hotelSetting, 5.0);
            $taxAmount = ($totalAmount * $gstRate) / 100;
            $splits = \App\Lib\TaxHelper::computeGstSplit($totalAmount, $gstRate, 'intra');

            $order->subtotal = $totalAmount;
            $order->tax_total = $taxAmount;
            $order->cgst_amount = $splits['cgst'];
            $order->sgst_amount = $splits['sgst'];
            $order->igst_amount = 0;
            $order->grand_total = $totalAmount + $taxAmount;
            $order->customer_gstin = $request->customer_gstin;
            $order->hsn_code = '996331';
            $order->save();

            if ($order->charge_to_room && $order->booking_id && \Illuminate\Support\Facades\Schema::hasTable('booking_restaurant_charges')) {
                $charge = [
                    'vendor_id' => getOwnerParentId(),
                    'booking_id' => $order->booking_id,
                    'room_no_snapshot' => $order->room_no_snapshot,
                    'guest_name_snapshot' => $order->guest_name_snapshot,
                    'order_id' => $order->id,
                    'amount' => $order->grand_total,
                    'description' => 'Restaurant POS order',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('booking_restaurant_charges', 'outlet_id')) {
                    $charge['outlet_id'] = getCurrentOutletId() ?: null;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('booking_restaurant_charges', 'hotel_id')) {
                    $charge['hotel_id'] = getCurrentHotelId() ?: null;
                }
                DB::table('booking_restaurant_charges')->insert($charge);
            }

            if ($order->mode === 'dine_in' && $order->table_id) {
                $table = RestaurantTable::find($order->table_id);
                if ($table) {
                    $table->is_occupied = true;
                    $table->save();
                }
            }

            DB::commit();

            // Automatically deduct raw inventory / ingredients via BOM recipe tracking
            try {
                $inventoryService = new \App\Services\InventoryDeductionService();
                $inventoryService->deductForRestaurantOrder($order);
            } catch (\Exception $e) {
                \Log::error("Failed to deduct inventory for order #{$order->id}: " . $e->getMessage());
            }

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

            // Notify Guest of new restaurant order if it belongs to a hotel guest booking
            if ($order->booking_id) {
                try {
                    $booking = \App\Models\Booking::with('user', 'guest')->find($order->booking_id);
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
            }

            return response()->json(['success' => 'Order placed successfully.', 'order_id' => $order->id]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('POS order failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Unable to place order. Please try again.'], 500);
        }
    }

    public function print($id)
    {
        $order = RestaurantOrder::with(['items.item', 'items.variant', 'table'])
            ->forCurrentVendor()
            ->findOrFail($id);
        $general = gs();
            $hotel = \App\Models\HotelSetting::where('owner_id', getOwnerParentId())->where('hotel_id', getCurrentHotelId())->first();
            return view('owner.restaurant.pos.print', compact('order', 'general', 'hotel'));
    }

    public function initiateOnlinePayment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:restaurant_orders,id',
            'amount' => 'nullable|numeric|min:0.01'
        ]);

        $order = RestaurantOrder::forCurrentVendor()
            ->findOrFail($request->order_id);

        $due = (float) $order->grand_total - (float) $order->paid_amount;
        if ($due <= 0) {
            return response()->json(['error' => 'No payment due'], 400);
        }
        $payable = $request->amount ? min($due, (float) $request->amount) : $due;

        $vendor = \App\Models\Owner::find($order->vendor_id ?? $order->owner_id);
        
        $orderData = [
            'receipt' => 'restaurant_' . $order->id . '_' . time(),
            'amount' => round($payable * 100),
            'currency' => 'INR',
            'notes' => ['restaurant_order_id' => $order->id],
        ];

        // Route Split Transfer
        if ($vendor && $vendor->razorpay_account_id) {
            $commissionType = gs('platform_commission_type');
            $commissionValue = gs('platform_commission_value');
            
            $platform_fee = $commissionType == 'percentage' 
                ? ($payable * $commissionValue) / 100 
                : $commissionValue;

            $vendor_amount = $payable - $platform_fee;

            if ($vendor_amount > 0) {
                $orderData['transfers'] = [
                    [
                        'account' => $vendor->razorpay_account_id,
                        'amount' => round($vendor_amount * 100),
                        'currency' => 'INR',
                        'notes' => [
                            'restaurant_order_id' => $order->id,
                        ],
                        'on_hold' => 0
                    ]
                ];
            }
        }

        $rzpOrder = $this->razorpay->order->create($orderData);

        if (isset($orderData['transfers'])) {
            \App\Models\RazorpayTransfer::create([
                'payment_log_id' => 0,
                'booking_id' => $order->booking_id ?? 0,
                'owner_id' => $vendor->id,
                'amount' => $vendor_amount,
                'platform_fee_retained' => $platform_fee,
                'status' => 'pending'
            ]);
        }

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'rzp_order_id' => $rzpOrder->id,
            'amount' => $payable,
            'currency' => 'INR',
            'razorpay_key' => config('razorpay.key', env('RAZORPAY_KEY')),
            'redirect_url' => route('owner.restaurant.pos.razorpay.confirm', ['order_id' => $order->id, 'rzp' => $rzpOrder->id]) . '?amount=' . $payable,
        ]);
    }

    public function confirmOnlinePayment($orderId, $rzp)
    {
        $order = RestaurantOrder::forCurrentVendor()
            ->findOrFail($orderId);

        $due = (float) $order->grand_total - (float) $order->paid_amount;
        if ($due <= 0) {
            return response()->json(['error' => 'No payment due'], 400);
        }
        $amount = request()->has('amount') ? min($due, (float) request()->get('amount')) : $due;

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'rzp_order_id' => $rzp,
            'amount' => $amount,
            'currency' => 'INR',
            'razorpay_key' => config('razorpay.key', env('RAZORPAY_KEY')),
        ]);
    }

    public function verifyOnlinePayment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:restaurant_orders,id',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $order = RestaurantOrder::forCurrentVendor()
            ->findOrFail($request->order_id);

        // Group 2 (FA-049/PAY-25, FA-061/X1, FA-062/X2, X3): the old code
        // verified the signature alone and credited a client-supplied
        // amount (or the full due). Now the payment is fetched from
        // Razorpay, must be captured, must belong to an order our server
        // created for THIS restaurant order (receipt "restaurant_{id}_..."),
        // and exactly the confirmed amount is credited, once.
        $due = (float) $order->grand_total - (float) $order->paid_amount;
        if ($due <= 0) {
            return response()->json(['error' => 'No payment due'], 400);
        }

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

        DB::transaction(function() use ($order, $amount, $request) {
            \App\Models\Restaurant\RestaurantOrderPayment::create([
                'vendor_id' => getOwnerParentId(),
                'order_id' => $order->id,
                'method' => 'online',
                'amount' => $amount,
                'reference' => $request->razorpay_payment_id,
            ]);

            $order->paid_amount = (float) $order->paid_amount + (float) $amount;
            if ($order->paid_amount >= (float) $order->grand_total) {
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

        return response()->json(['success' => true, 'message' => 'Payment successful']);
    }
}
