<?php

namespace App\Http\Controllers\Api\Owner\Bar;

use App\Http\Controllers\Controller;
use App\Models\BarOrder;
use App\Models\Booking;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Razorpay\Api\Api as RazorpayApi;

class BarOrderController extends Controller
{
    public function pos()
    {
        $owner_id = getOwnerParentId();
        if (!$owner_id && auth()->user()) {
            $owner_id = auth()->user()->id;
        }
        $items = \App\Models\BarItem::where('owner_id', $owner_id)->where('status', 1)->get();
        $categories = $items->pluck('category')->unique();
        $bookings = \App\Models\Booking::currentOwner()->active()->with(['user', 'guest', 'activeBookedRooms.room'])->get();

        $tables = \App\Models\Restaurant\RestaurantTable::where(function ($q) {
                $q->where('owner_id', getOwnerParentId())
                    ->orWhere('vendor_id', getOwnerParentId());
            })
            ->where('is_active', true)
            ->orderByRaw("CASE WHEN name REGEXP '.*[0-9]$' THEN CAST(SUBSTRING_INDEX(name, ' ', -1) AS UNSIGNED) ELSE 999999 END")
            ->orderBy('name')
            ->get();

        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], [
            'items'      => $items,
            'categories' => $categories,
            'bookings'   => $bookings,
            'tables'     => $tables,
            'general'    => $general,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'table_no'           => 'nullable|string',
            'guest_type'         => 'required|in:new,hotel_guest',
            'booking_id'         => 'nullable|exists:bookings,id',
            'payment_method'     => 'required_if:guest_type,new|nullable|in:cash,online,razorpay,upi',
            'items'              => 'required|array|min:1',
            'items.*.id'         => 'required|exists:bar_items,id',
            'items.*.quantity'   => 'required|integer|min:1',
            // Sprint 6.1 — optional pour size per line (30/60/90 ml for spirits,
            // 330/500/650 ml for beer). Null means full bottle / line item.
            'items.*.pour_ml'    => 'nullable|integer|min:1|max:5000',
        ]);

        // Pre-flight stock check — refuse the order if ANY line exceeds
        // available stock, instead of silently letting the cart oversell.
        $itemsById = \App\Models\BarItem::whereIn('id', collect($request->items)->pluck('id'))
            ->where('status', 1)
            ->get()
            ->keyBy('id');
        $insufficient = [];
        foreach ($request->items as $cartItem) {
            $item = $itemsById->get($cartItem['id']);
            if (!$item) {
                return responseError('validation_error', ['Item ' . $cartItem['id'] . ' not available.']);
            }
            // The actual DB column is `stock_qty` (see
            // 2026_03_21_105732_create_bar_items_table). The previous code
            // referenced a non-existent `stock_quantity` so the stock check
            // silently no-op'd. Fixed in Sprint 6.1.
            if ((int) $item->stock_qty < (int) $cartItem['quantity']) {
                $insufficient[] = $item->name . ' (have ' . (int) $item->stock_qty . ', need ' . (int) $cartItem['quantity'] . ')';
            }
        }
        if ($insufficient) {
            return responseError('validation_error',
                ['Insufficient stock: ' . implode(', ', $insufficient)]
            );
        }

        try {
            DB::beginTransaction();

            $order = new BarOrder();
            $order->owner_id     = getOwnerParentId() ?? auth()->user()->id;
            $order->order_number = getTrx(8);
            $order->table_no     = $request->table_no;

            if ($request->guest_type === 'hotel_guest') {
                $order->booking_id     = $request->booking_id;
                $order->payment_status = 'room_charge';
            } else {
                // Razorpay is still 'pending' at this point — gets flipped to
                // 'paid' only after verifyRazorpay() validates the signature.
                $order->payment_status = $request->payment_method === 'cash' ? 'paid' : 'pending';
            }
            $order->payment_method = $request->payment_method;
            $order->status         = 'pending';
            $order->save();

            $subtotal = 0;
            $gstTaxableAmount = 0;
            $vatTaxableAmount = 0;

            foreach ($request->items as $cartItem) {
                $item = $itemsById->get($cartItem['id']);
                $qty = (int) $cartItem['quantity'];
                $lineTotal = (float) $item->price * $qty;
                $subtotal += $lineTotal;

                if ($item->is_alcohol) {
                    $vatTaxableAmount += $lineTotal;
                } else {
                    $gstTaxableAmount += $lineTotal;
                }

                // Sprint 6.1 — record peg pour size when provided. pour_total_ml
                // is qty × pour_ml so reports can sum ml served per brand for
                // variance analysis without re-walking the cart.
                $pourMl = isset($cartItem['pour_ml']) ? (int) $cartItem['pour_ml'] : null;
                $pourTotalMl = $pourMl !== null ? $pourMl * $qty : null;

                \App\Models\BarOrderItem::create([
                    'bar_order_id'  => $order->id,
                    'bar_item_id'   => $item->id,
                    'name'          => $item->name,
                    'qty'           => $qty,
                    'pour_ml'       => $pourMl,
                    'pour_total_ml' => $pourTotalMl,
                    'unit_price'    => $item->price,
                    'total_price'   => $lineTotal,
                ]);

                // Stock was validated up-front; safe to decrement unconditionally.
                $item->decrement('stock_qty', $qty);

                // When pour-ml is tracked we also decrement the ml-level stock
                // for variance audits. Only decrement if the column exists and
                // is non-null (a vendor may not be using ml-tracking yet).
                if ($pourTotalMl !== null && \Illuminate\Support\Facades\Schema::hasColumn('bar_items', 'stock_ml')) {
                    if ($item->stock_ml !== null) {
                        $item->decrement('stock_ml', $pourTotalMl);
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
            // Group 9: there is no tax_amount column on bar_orders (the
            // `tax` column above holds the same value) — assigning it
            // 500d every bar order on the totals save.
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

            $payload = [
                'order_id'     => $order->id,
                'order_number' => $order->order_number,
                'subtotal'     => $subtotal,
                // Group 9: was $taxAmount (undefined) — the computed value
                // is $totalTax. This only surfaced once the tax_amount
                // column error above was fixed.
                'tax_amount'   => $totalTax,
                'total_amount' => $order->total_amount,
            ];

            // Razorpay native handoff — same shape as Resort/Event so the
            // Flutter RazorpayService can launch checkout directly.
            if ($request->payment_method === 'razorpay' && $request->guest_type === 'new') {
                try {
                    $payload['razorpay'] = $this->createRazorpayOrder($order, (float) $order->total_amount);
                } catch (\Throwable $e) {
                    $payload['razorpay_error'] = $e->getMessage();
                }
            }

            $owner = authOwner() ?: \App\Models\Owner::find(getOwnerParentId());
            $outlet = \App\Models\BusinessOutlet::find(getCurrentOutletId());
            $upiId = ($outlet && $outlet->upi_id) ? $outlet->upi_id : ($owner?->upi_id ?: 'pixelgo@upi');
            $upiName = ($outlet && $outlet->upi_name) ? $outlet->upi_name : ($owner?->upi_name ?: (($owner && ($owner->firstname || $owner->lastname)) ? trim($owner->firstname . ' ' . $owner->lastname) : 'PixelGo HMS'));
            
            $upiString = "upi://pay?pa=" . $upiId . "&pn=" . urlencode($upiName) . "&am=" . number_format($order->total_amount, 2, '.', '') . "&tr=BAR" . $order->id . "&tn=BarOrder" . $order->id . "&cu=INR";
            $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($upiString);

            $payload['upi_string'] = $upiString;
            $payload['qr_code_url'] = $qrCodeUrl;
            $payload['payment_method'] = $request->payment_method;

            // Group 9 (FA-277): a room-charge bar order must post to the
            // guest folio like a restaurant order does. The old code set
            // payment_status='room_charge' but never wrote the charge
            // row, so the folio never saw the bar spend. order_id stays
            // NULL: it references a restaurant order, not a bar order;
            // the description identifies the row.
            if ($order->payment_status === 'room_charge' && $order->booking_id && Schema::hasTable('booking_restaurant_charges')) {
                $folioBooking = Booking::currentOwner()->active()->with(['guest:id,name', 'activeBookedRooms.room:id,room_number'])->find($order->booking_id);
                $charge = [
                    'vendor_id' => getOwnerParentId(),
                    'booking_id' => $order->booking_id,
                    'room_no_snapshot' => $folioBooking?->activeBookedRooms->first()?->room?->room_number,
                    'guest_name_snapshot' => $folioBooking?->guest?->name,
                    'order_id' => null,
                    'amount' => $order->total_amount,
                    'description' => 'Bar POS order',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if (Schema::hasColumn('booking_restaurant_charges', 'outlet_id')) {
                    $charge['outlet_id'] = getCurrentOutletId() ?: null;
                }
                if (Schema::hasColumn('booking_restaurant_charges', 'hotel_id')) {
                    $charge['hotel_id'] = getCurrentHotelId() ?: null;
                }
                DB::table('booking_restaurant_charges')->insert($charge);
            }

            DB::commit();

            return responseSuccess('success', ['Order placed successfully'], $payload);
        } catch (\Exception $e) {
            DB::rollBack();
            return responseError('validation_error', [$e->getMessage()]);
        }
    }

    /**
     * Open a Razorpay Route order for the outstanding due against an existing
     * bar order. Called from the Flutter POS when the cashier flips a pending
     * order's payment method to razorpay after the fact.
     */
    public function initiateRazorpay($id)
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $order = BarOrder::where('owner_id', $owner_id)->findOrFail($id);
        $due = max(0, (float) $order->total_amount - (float) ($order->paid_amount ?? 0));
        if ($due <= 0) {
            return responseError('validation_error', ['No payment due for this order.']);
        }

        try {
            $payload = $this->createRazorpayOrder($order, $due);
        } catch (\Throwable $e) {
            return responseError('validation_error', [$e->getMessage()]);
        }

        return responseSuccess('success', ['Razorpay order created'], [
            'razorpay'     => $payload,
            'order_number' => $order->order_number,
        ]);
    }

    public function verifyRazorpay(Request $request, $id)
    {
        $request->validate([
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $order = BarOrder::where('owner_id', $owner_id)->findOrFail($id);

        // Group 2 (FA-015/PAY-28, FA-061/X1, FA-062/X2, X3): the old code
        // verified the signature alone and set paid_amount to the full
        // total. Now the payment is fetched from Razorpay, must be
        // captured, must belong to an order our server created for THIS bar
        // order (receipt "bar_{id}_..."), and exactly the confirmed amount
        // is credited. Paid flips only on full payment.
        $due = max(0, (float) $order->total_amount - (float) ($order->paid_amount ?? 0));
        if ($due <= 0) {
            return responseError('validation_error', ['No payment due for this order.'], 400);
        }

        $verify = app(\App\Services\RazorpayVerifyService::class);

        if ($verify->alreadyCredited($request->razorpay_payment_id)) {
            return responseError('validation_error', ['This payment has already been processed'], 422);
        }

        try {
            $confirmed = $verify->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round($due * 100),
                ['bar_' . $order->id . '_'],
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return responseError('validation_error', [$e->getMessage()], 422);
        }

        $order->paid_amount    = (float) ($order->paid_amount ?? 0) + $confirmed['amount'];
        if ((float) $order->paid_amount >= (float) $order->total_amount) {
            $order->payment_status = 'paid';
        }
        $order->payment_method = 'razorpay';
        $order->save();

        // Group 2 & Issue 2: sync transfer execution proof from Razorpay
        app(\App\Services\RazorpayVerifyService::class)->syncPaymentTransfers(
            $request->razorpay_payment_id,
            $order->id,
            null,
            $this->razorpay
        );

        return responseSuccess('success', ['Payment verified'], [
            'order_id' => $order->id,
            'status'   => $order->payment_status,
        ]);
    }

    public function index()
    {
        $owner_id = getOwnerParentId();
        if (!$owner_id && auth()->user()) {
            $owner_id = auth()->user()->id;
        }
        $orders = BarOrder::where('owner_id', $owner_id)->with('items')->latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['orders' => $orders]);
    }

    public function status(Request $request, $id)
    {
        $request->validate([
            'status'         => 'required|in:pending,served,cancelled',
            'payment_status' => 'required|in:pending,paid,room_charge',
        ]);

        $owner_id = getOwnerParentId();
        if (!$owner_id && auth()->user()) {
            $owner_id = auth()->user()->id;
        }
        $order = BarOrder::where('owner_id', $owner_id)->findOrFail($id);
        $order->status         = $request->status;
        $order->payment_status = $request->payment_status;
        $order->save();

        return responseSuccess('success', ['Order status updated successfully.']);
    }

    /**
     * Build a Razorpay Route order with vendor commission split. Mirrors the
     * pattern in Resort/Event controllers so the Flutter RazorpayService
     * can launch checkout with no extra mapping.
     */
    protected function createRazorpayOrder(BarOrder $order, float $due): array
    {
        $key    = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));

        if (!$key || !$secret) {
            throw new \RuntimeException('Razorpay is not configured by the platform admin.');
        }

        $api = new RazorpayApi($key, $secret);

        $orderData = [
            'receipt'  => 'bar_' . $order->id . '_' . substr((string) now()->timestamp, -8),
            'amount'   => (int) round($due * 100),
            'currency' => 'INR',
            'notes'    => [
                'bar_order_id' => $order->id,
                'order_number' => $order->order_number,
            ],
        ];

        $vendor = Owner::find($order->owner_id);
        // Shared split resolver (commission + franchise two-transfer):
        // a blocked franchise outlet throws here, before any order.
        $split = (new \App\Services\RazorpayVerifyService())->buildSplitTransfers(
            $due, $vendor, function_exists('getCurrentOutletId') ? getCurrentOutletId() : null,
            $order->id, ['bar_order_id' => $order->id]
        );
        if ($split['blocked'] !== null) {
            \App\Services\RazorpayVerifyService::recordUnlinkedPayable($split, $order->id);
            throw new \RuntimeException($split['blocked']);
        }
        $platformFee = $split['platform_fee'];
        $vendorAmount = $split['vendor_amount'];
        $splitAttached = !empty($split['transfers']);
        if ($splitAttached) {
            $orderData['transfers'] = $split['transfers'];
        }

        $rzpOrder = $api->order->create($orderData);

        if ($splitAttached) {
            foreach ($split['rows'] as $row) {
                RazorpayTransfer::create([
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

        return [
            'order_id'       => $rzpOrder['id'],
            'amount'         => $due,
            'amount_paise'   => (int) round($due * 100),
            'currency'       => 'INR',
            'key'            => $key,
            'split_attached' => $splitAttached,
            'platform_fee'   => $platformFee,
            'vendor_amount'  => $vendorAmount,
            'vendor_linked'  => $vendor && $vendor->razorpay_account_id ? true : false,
            'description'    => 'Bar order ' . $order->order_number,
        ];
    }
}
