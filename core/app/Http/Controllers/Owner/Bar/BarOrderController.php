<?php

namespace App\Http\Controllers\Owner\Bar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarOrder;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\DB;

class BarOrderController extends Controller
{
    protected $razorpay;

    public function __construct()
    {
        $key = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));
        $this->razorpay = new Api($key, $secret);
    }

    public function pos()
    {
        $pageTitle = 'Bar POS';
        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }
        $items = \App\Models\BarItem::where('owner_id', $owner_id)->where('status', 1)->with('barCategory', 'variants')->get();
        $categories = \App\Models\Bar\BarCategory::currentOwner()->where('status', 1)->get();
        $bookings = \App\Models\Booking::currentOwner()->active()->with(['user', 'guest', 'activeBookedRooms.room'])->get();
        
        $tables = \App\Models\Bar\BarTable::where('owner_id', getOwnerParentId())
            ->where('status', 1)
            ->orderByRaw("CASE WHEN name REGEXP '.*[0-9]$' THEN CAST(SUBSTRING_INDEX(name, ' ', -1) AS UNSIGNED) ELSE 999999 END")
            ->orderBy('name')
            ->get();

        $general = gs();
        return view('owner.bar.pos.index', compact('pageTitle', 'items', 'categories', 'bookings', 'tables', 'general'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'table_no' => 'nullable|string',
            'guest_name' => 'nullable|string',
            'guest_type' => 'required|in:new,hotel_guest',
            'booking_id' => 'nullable|exists:bookings,id',
            'payment_method' => 'required_if:guest_type,new|nullable|in:cash,online',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:bar_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'customer_gstin' => 'nullable|string|max:15',
        ]);

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $order = new \App\Models\BarOrder();
            $order->owner_id = getOwnerParentId() ?? authOwner()->id;
            $order->order_number = getTrx(8);
            $order->table_no = $request->table_no;
            $order->guest_name = $request->guest_name;
            
            if ($request->guest_type === 'hotel_guest') {
                $order->booking_id = $request->booking_id;
                $order->payment_status = 'room_charge'; 
            } else {
                $order->payment_status = $request->payment_method == 'online' ? 'paid' : 'pending';
            }
            
            $order->status = 'pending';
            $order->save();

            $subtotal = 0;
            $gstTaxableAmount = 0;
            $vatTaxableAmount = 0;

            foreach ($request->items as $cartItem) {
                $item = \App\Models\BarItem::find($cartItem['id']);
                if ($item) {
                    $variantName = '';
                    $itemPrice = $item->price;
                    $variantMl = 0;
                    if (isset($cartItem['variant_id']) && $cartItem['variant_id']) {
                        $variant = \App\Models\Bar\BarVariant::find($cartItem['variant_id']);
                        if ($variant) {
                            $variantName = ' - ' . $variant->name;
                            $itemPrice = $variant->price;
                            if (isset($variant->volume_ml) && (float)$variant->volume_ml > 0) {
                                $variantMl = (float)$variant->volume_ml;
                            } elseif (preg_match('/(\d+)\s*ml/i', $variant->name, $matches)) {
                                $variantMl = (float)$matches[1];
                            }
                        }
                    }

                    $lineTotal = $itemPrice * $cartItem['quantity'];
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
                        'qty' => $cartItem['quantity'],
                        'unit_price' => $itemPrice,
                        'total_price' => $lineTotal
                    ]);

                    // Volume & Stock Reconciliation
                    $qtyOrdered = (int) $cartItem['quantity'];
                    $bottleCap = (float)($item->bottle_capacity_ml ?? 0) > 0 
                        ? (float)$item->bottle_capacity_ml 
                        : ((float)($item->volume_ml ?? 0) > 0 ? (float)$item->volume_ml : 750.0);

                    $preStock = $item->stock_qty;

                    if ($variantMl > 0) {
                        $totalDispensedNow = $variantMl * $qtyOrdered;
                        $currentAccumulatedMl = (float)($item->total_ml_dispensed ?? 0) + $totalDispensedNow;

                        if ($currentAccumulatedMl >= $bottleCap) {
                            $bottlesConsumed = (int) floor($currentAccumulatedMl / $bottleCap);
                            $item->stock_qty = max(0, $item->stock_qty - $bottlesConsumed);
                            $item->total_ml_dispensed = fmod($currentAccumulatedMl, $bottleCap);
                        } else {
                            $item->total_ml_dispensed = $currentAccumulatedMl;
                        }
                        $item->save();

                        if (\Illuminate\Support\Facades\Schema::hasTable('bar_stock_logs')) {
                            DB::table('bar_stock_logs')->insert([
                                'owner_id' => $order->owner_id,
                                'item_id' => $item->id,
                                'type' => 'out',
                                'quantity' => $qtyOrdered,
                                'pre_stock' => $preStock,
                                'post_stock' => $item->stock_qty,
                                'remark' => "Dispensed {$totalDispensedNow}ml ({$item->name}{$variantName}) - Order #{$order->order_number}",
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    } else {
                        if ($item->stock_qty >= $qtyOrdered) {
                            $item->decrement('stock_qty', $qtyOrdered);
                        }
                        if (\Illuminate\Support\Facades\Schema::hasTable('bar_stock_logs')) {
                            DB::table('bar_stock_logs')->insert([
                                'owner_id' => $order->owner_id,
                                'item_id' => $item->id,
                                'type' => 'out',
                                'quantity' => $qtyOrdered,
                                'pre_stock' => $preStock,
                                'post_stock' => $item->stock_qty,
                                'remark' => "Dispensed {$qtyOrdered} unit(s) ({$item->name}{$variantName}) - Order #{$order->order_number}",
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }

            // Indian GST and VAT compliance logic
            $outletId = getCurrentOutletId();
            $outlet = $outletId ? \App\Models\BusinessOutlet::find($outletId) : null;
            
            $vatPercent = $outlet ? (float) $outlet->vat_percent : 0.0;
            if ($vatPercent <= 0) {
                $vatPercent = 20.0; // standard fallback VAT for liquor
            }

            // GST Rate for non-alcohol items: 18% standard
            $gstRate = 18.0;
            $gstAmount = ($gstTaxableAmount * $gstRate) / 100;
            $splits = \App\Lib\TaxHelper::computeGstSplit($gstTaxableAmount, $gstRate, 'intra');
            $cgstAmount = $splits['cgst'];
            $sgstAmount = $splits['sgst'];

            $vatAmount = ($vatTaxableAmount * $vatPercent) / 100;
            $totalTax = $gstAmount;

            $order->subtotal     = $subtotal;
            if (\Illuminate\Support\Facades\Schema::hasColumn('bar_orders', 'tax')) {
                $order->tax = $totalTax;
            }
            // No tax_amount column on bar_orders — `tax` above holds the GST amount.
            $order->cgst_amount  = $cgstAmount;
            $order->sgst_amount  = $sgstAmount;
            $order->igst_amount  = 0;
            $order->tax_percent  = $gstRate;
            $order->vat_amount   = $vatAmount;
            $order->vat_percent  = $vatPercent;
            $order->total_amount = $subtotal + $totalTax + $vatAmount;
            $order->customer_gstin = $request->customer_gstin;
            $order->hsn_code     = '996331';
            $order->save();

            \Illuminate\Support\Facades\DB::commit();

            // Notify Kitchen/Bar staff of new Bar KOT
            try {
                $notificationService = new \App\Services\NotificationService();
                $notificationService->notifyRestaurant(
                    $order->owner_id,
                    'New Bar Order Ticket (KOT)',
                    "Order #" . $order->order_number . " has been placed. Please prepare the items."
                );
            } catch (\Exception $e) {
                \Log::error("Failed to send Bar KOT notification: " . $e->getMessage());
            }

            // Notify Guest of new Bar order if it belongs to a hotel guest booking
            if ($order->booking_id) {
                try {
                    $booking = \App\Models\Booking::with('user', 'guest')->find($order->booking_id);
                    $recipient = $booking ? ($booking->user ?? $booking->guest) : null;
                    if ($recipient) {
                        notify($recipient, 'DEFAULT', [
                            'subject' => 'New Bar Order Placed',
                            'message' => 'Your bar order #' . $order->order_number . ' has been placed successfully for a total of ' . showAmount($order->total_amount) . '.'
                        ], ['whatsapp'], false);
                    }
                } catch (\Exception $e) {
                    \Log::error("Failed to send guest bar order notification: " . $e->getMessage());
                }
            }

            return response()->json([
                'success' => 'Order placed successfully',
                'order_id' => $order->id
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function index()
    {
        $pageTitle = 'Bar Orders (POS)';
        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }
        $orders = BarOrder::where('owner_id', $owner_id)->with('items')->latest()->paginate(getPaginate());
        return view('owner.bar.orders.index', compact('pageTitle', 'orders'));
    }

    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,served,cancelled',
            'payment_status' => 'required|in:pending,paid,room_charge'
        ]);

        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }
        $order = BarOrder::where('owner_id', $owner_id)->findOrFail($id);
        $order->status = $request->status;
        $order->payment_status = $request->payment_status;
        $order->save();

        $notify[] = ['success', 'Order status updated successfully.'];
        return back()->withNotify($notify);
    }

    public function initiateOnlinePayment(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:bar_orders,id',
            'amount' => 'nullable|numeric|min:0.01'
        ]);

        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }

        $order = BarOrder::where('owner_id', $owner_id)->findOrFail($request->order_id);

        $due = (float) $order->total_amount; 
        if ($due <= 0) {
            return response()->json(['error' => 'No payment due'], 400);
        }
        $payable = $request->amount ? min($due, (float) $request->amount) : $due;

        $vendor = \App\Models\Owner::find($order->owner_id);
        $verify = app(\App\Services\RazorpayVerifyService::class);
        try {
            $splitResult = $verify->createOrderWithSplit([
                'receipt' => 'bar_' . $order->id . '_' . time(),
                'amount' => (int) round($payable * 100),
                'currency' => 'INR',
                'notes' => [
                    'bar_order_id' => $order->id,
                ],
            ], $vendor, (float) $payable, $order->id, $this->razorpay, (int) ($order->outlet_id ?? 0) ?: (function_exists('getCurrentOutletId') ? getCurrentOutletId() : null));
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['error' => 'Payment gateway could not attach the vendor split. Please ask the vendor to fix their linked Razorpay account and try again.'], 502);
        }

        $rzpOrderId = $splitResult['order_id'];

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'rzp_order_id' => $rzpOrderId,
            'amount' => $payable,
            'currency' => 'INR',
            'split_attached' => $splitResult['split_attached'],
            'razorpay_key' => config('razorpay.key', env('RAZORPAY_KEY')),
            'redirect_url' => route('owner.bar.pos.razorpay.confirm', ['order_id' => $order->id, 'rzp' => $rzpOrderId]) . '?amount=' . $payable,
        ]);
    }

    public function confirmOnlinePayment($orderId, $rzp)
    {
        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }

        $order = BarOrder::where('owner_id', $owner_id)->findOrFail($orderId);

        $due = (float) $order->total_amount;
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
            'order_id' => 'required|exists:bar_orders,id',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }

        $order = BarOrder::where('owner_id', $owner_id)->findOrFail($request->order_id);

        $due = (float) $order->total_amount;
        if ($due <= 0) {
            return response()->json(['error' => 'No payment due'], 400);
        }

        $verify = app(\App\Services\RazorpayVerifyService::class);

        // Idempotency check
        if ($order->payment_status === 'paid' && $order->payment_method === 'razorpay') {
            return response()->json(['success' => true, 'message' => 'Payment already verified']);
        }

        // Group 2 & Issue 5: verify signature, fetch payment, verify captured, receipt prefix match
        try {
            $confirmed = $verify->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round($due * 100),
                ['bar_' . $order->id . '_'],
                null,
                $this->razorpay
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        $order->paid_amount = (float) ($order->paid_amount ?? 0) + $confirmed['amount'];
        if ((float) $order->paid_amount >= (float) $order->total_amount) {
            $order->payment_status = 'paid';
        }
        $order->payment_method = 'razorpay';
        $order->save();

        // Group 2 & Issue 2/5: sync transfer execution proof from Razorpay
        $verify->syncPaymentTransfers(
            $request->razorpay_payment_id,
            $order->id,
            null,
            $this->razorpay
        );

        return response()->json(['success' => true, 'message' => 'Payment successful']);
    }
}
