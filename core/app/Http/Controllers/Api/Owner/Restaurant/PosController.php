<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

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
        return responseSuccess('success', ['Data fetched successfully'], ['categories' => $categories, 'foodItems' => $foodItems, 'tables' => $tables, 'bookings' => $bookings, 'general' => $general]);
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
            'payment_method' => 'required_if:guest_type,new|nullable|in:cash,upi,card,online,razorpay',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:restaurant_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.variant_id' => 'nullable|exists:restaurant_item_variants,id',
            'customer_gstin' => 'nullable|string|max:15',
            'place_of_supply' => 'nullable|string|max:2',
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
            $ownerId = getOwnerParentId();
            $outletId = getCurrentOutletId();
            $order->mode = $request->mode;
            if ($request->mode === 'dine_in') {
                $table = RestaurantTable::where(function ($q) use ($ownerId) {
                        $q->where('owner_id', $ownerId)->orWhere('vendor_id', $ownerId);
                    })
                    ->when($outletId > 0 && \Illuminate\Support\Facades\Schema::hasColumn('restaurant_tables', 'outlet_id'), fn ($q) => $q->where('outlet_id', $outletId))
                    ->find($request->table_id);
                if (!$table) {
                    DB::rollBack();
                    return response()->json(['message' => 'Selected table does not belong to your outlet.'], 403);
                }
                $order->table_id = $table->id;
            } else {
                $order->table_id = null;
            }

            if ($request->guest_type === 'hotel_guest') {
                if (!$request->booking_id) {
                    DB::rollBack();
                    return response()->json(['message' => 'Select booking for hotel guest'], 422);
                }
                $booking = Booking::currentOwner()->active()->with(['user:id,firstname,lastname', 'guest:id,name', 'activeBookedRooms.room:id,room_number'])->find($request->booking_id);
                if (!$booking) {
                    DB::rollBack();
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
            // Group 9 (FA-101): an order placed here goes straight to the
            // kitchen. The old code never set a status, so the row stayed
            // 'open' and KitchenController::index (status='in_kitchen')
            // never listed it - POS orders never reached the KDS.
            $order->status = 'in_kitchen';
            $order->kitchen_status = 'received';
            $order->in_kitchen_at = now();
            // Fallback to handle the id=0 PRIMARY KEY collision on legacy DBs
            // where AUTO_INCREMENT was dropped. The migration
            // 2026_06_06_120000_ensure_restaurant_order_pks_autoincrement
            // permanently fixes the schema; this block remains as a safety net.
            // Wrap in a transaction with row-level lock to make max(id)+1
            // race-safe against concurrent POS terminals.
            try {
                $order->save();
            } catch (\Illuminate\Database\QueryException $qe) {
                if (!str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                    throw $qe;
                }
                DB::transaction(function () use ($order) {
                    $nextId = (int) DB::table('restaurant_orders')
                        ->lockForUpdate()
                        ->max('id') + 1;
                    $order->id = $nextId > 0 ? $nextId : 1;
                    $order->save();
                });
            }

            $totalAmount = 0;
            foreach ($request->items as $itemData) {
                $item = RestaurantItem::currentOwner()->find($itemData['id']);
                if (!$item) {
                    DB::rollBack();
                    return response()->json(['message' => 'One or more menu items do not belong to your outlet.'], 403);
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
                    if (!str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                        throw $qe;
                    }
                    DB::transaction(function () use ($order, $item, $variantId, $itemData, $price, $lineTotal) {
                        $nextLineId = (int) DB::table('restaurant_order_items')
                            ->lockForUpdate()
                            ->max('id') + 1;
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
                    });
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
            $order->place_of_supply = $request->place_of_supply;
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

            $owner = authOwner();
            $outlet = \App\Models\BusinessOutlet::find(getCurrentOutletId());
            $upiId = ($outlet && $outlet->upi_id) ? $outlet->upi_id : ($owner->upi_id ?: 'pixelgo@upi');
            $upiName = ($outlet && $outlet->upi_name) ? $outlet->upi_name : ($owner->upi_name ?: (($owner->firstname || $owner->lastname) ? trim($owner->firstname . ' ' . $owner->lastname) : 'PixelGo HMS'));

            $upiString = "upi://pay?pa=" . $upiId . "&pn=" . urlencode($upiName) . "&am=" . number_format($order->grand_total, 2, '.', '') . "&tr=RESTO" . $order->id . "&tn=RestoOrder" . $order->id . "&cu=INR";
            $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($upiString);

            DB::commit();
            return response()->json([
                'success' => 'Order placed successfully.',
                'order_id' => $order->id,
                'upi_string' => $upiString,
                'qr_code_url' => $qrCodeUrl,
                'amount' => $order->grand_total,
                'payment_method' => $order->payment_method
            ]);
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
            return responseSuccess('success', ['Data fetched successfully'], ['order' => $order, 'general' => $general, 'hotel' => $hotel]);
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

        $orderData = [
            'receipt' => 'restaurant_' . $order->id . '_' . time(),
            'amount' => (int) round($payable * 100),
            'currency' => 'INR',
            'notes' => ['restaurant_order_id' => $order->id],
        ];

        // Vendor Route split via the shared resolver (commission +
        // franchise two-transfer). A blocked franchise outlet throws
        // before any order is created.
        $vendor = \App\Models\Owner::find(getOwnerParentId());
        $split = (new \App\Services\RazorpayVerifyService())->buildSplitTransfers(
            $payable, $vendor, function_exists('getCurrentOutletId') ? getCurrentOutletId() : null,
            $order->id, ['restaurant_order_id' => $order->id]
        );
        if ($split['blocked'] !== null) {
            \App\Services\RazorpayVerifyService::recordUnlinkedPayable($split, $order->id);
            return response()->json(['error' => $split['blocked']], 502);
        }
        $platformFee = $split['platform_fee'];
        $vendorAmount = $split['vendor_amount'];
        $splitAttached = !empty($split['transfers']);
        if ($splitAttached) {
            $orderData['transfers'] = $split['transfers'];
        }

        // Phase 1 defect (a): a Razorpay rejection here used to surface
        // as an unhandled 500. Return the same clean 502 the other
        // split callers return, and queue manual review when the split
        // was attached.
        try {
            $rzpOrder = $this->razorpay->order->create($orderData);
        } catch (\Throwable $e) {
            Log::error('Razorpay Route split rejected for restaurant order #' . $order->id . ': ' . $e->getMessage() . '. Order NOT created.');
            if ($splitAttached) {
                try {
                    $note = new \App\Models\AdminNotification();
                    $note->owner_id = $vendor->id ?? 0;
                    $note->title = 'Manual review: Razorpay Route split rejected for restaurant order #' . $order->id . ' (vendor #' . ($vendor->id ?? 0) . '). Guest must retry after the vendor linked account is fixed.';
                    $note->save();
                } catch (\Throwable $notifyError) {
                    Log::warning('Could not queue Route split manual-review notification: ' . $notifyError->getMessage());
                }
            }
            return response()->json(['error' => 'Payment gateway could not attach the vendor split. Please ask the vendor to fix their linked Razorpay account and try again.'], 502);
        }

        if ($splitAttached) {
            foreach ($split['rows'] as $row) {
                \App\Models\RazorpayTransfer::create([
                    'payment_log_id' => 0,
                    'booking_id' => $order->id,
                    'owner_id' => $row['owner_id'],
                    'amount' => $row['amount'],
                    'platform_fee_retained' => $row['platform_fee_retained'],
                    'status' => 'pending',
                    'outlet_id' => $split['outlet_id'],
                    'franchise_agreement_id' => $split['agreement']?->id,
                    'transfer_role' => $row['role'],
                    'razorpay_account_id' => $row['account'],
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'rzp_order_id' => $rzpOrder->id,
            'amount' => $payable,
            'amount_paise' => (int) round($payable * 100),
            'currency' => 'INR',
            'razorpay_key' => config('razorpay.key', env('RAZORPAY_KEY')),
            'split_attached' => $splitAttached,
            'vendor_amount' => $vendorAmount,
            'platform_fee' => $platformFee,
            'vendor_linked' => $vendor && $vendor->razorpay_account_id ? true : false,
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

        // Group 2 (FA-014/PAY-23, FA-061/X1, FA-062/X2, X3): the old code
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

        // Group 2 & Issue 2/6: sync transfer execution proof from Razorpay
        app(\App\Services\RazorpayVerifyService::class)->syncPaymentTransfers(
            $request->razorpay_payment_id,
            $order->id,
            null,
            $this->razorpay
        );

        return response()->json(['success' => true, 'message' => 'Payment successful']);
    }
}
