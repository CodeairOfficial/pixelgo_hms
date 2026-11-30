<?php

namespace App\Http\Controllers\Api\Owner\Bar;

use App\Http\Controllers\Controller;
use App\Models\BarOrder;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $ownerId = getOwnerParentId() ?: (int) auth()->id();
        $outletId = (int) (session('active_outlet_id') ?: getCurrentOutletId());
        $inventoryService = app(\App\Services\Bar\BarInventoryService::class);

        try {
            DB::beginTransaction();

            $itemIds = collect($request->items)->pluck('id')->unique()->values()->all();
            $itemsQuery = \App\Models\BarItem::whereIn('id', $itemIds)
                ->where('owner_id', $ownerId)
                ->where('status', 1);
            if ($outletId > 0 && \Illuminate\Support\Facades\Schema::hasColumn('bar_items', 'outlet_id')) {
                $itemsQuery->where(function ($q) use ($outletId) {
                    $q->where('outlet_id', $outletId)->orWhereNull('outlet_id');
                });
            }
            $itemsById = $itemsQuery->lockForUpdate()->get()->keyBy('id');

            foreach ($request->items as $cartItem) {
                if (!$itemsById->has($cartItem['id'])) {
                    DB::rollBack();
                    return responseError('unauthorized_item', ['Item ' . $cartItem['id'] . ' is unavailable or does not belong to your outlet.'], 403);
                }
            }

            $order = new BarOrder();
            $order->owner_id     = $ownerId;
            if ($outletId > 0 && \Illuminate\Support\Facades\Schema::hasColumn('bar_orders', 'outlet_id')) {
                $order->outlet_id = $outletId;
            }
            $order->order_number = getTrx(8);
            $order->table_no     = $request->table_no;

            if ($request->guest_type === 'hotel_guest') {
                $booking = \App\Models\Booking::where('owner_id', $ownerId)->active()->find($request->booking_id);
                if (!$booking) {
                    DB::rollBack();
                    return responseError('unauthorized_booking', ['Selected booking does not belong to your property or is inactive.'], 403);
                }
                $order->booking_id     = $booking->id;
                $order->payment_status = 'room_charge';
            } else {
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
                $pourMl = isset($cartItem['pour_ml']) ? (int) $cartItem['pour_ml'] : null;
                $pourTotalMl = $pourMl !== null ? $pourMl * $qty : null;

                try {
                    $inventoryService->deductForLine($item, $qty, $pourMl);
                } catch (\InvalidArgumentException $e) {
                    DB::rollBack();
                    return responseError('validation_error', [$e->getMessage()], 422);
                }

                $lineTotal = (float) $item->price * $qty;
                $subtotal += $lineTotal;

                if ($item->is_alcohol) {
                    $vatTaxableAmount += $lineTotal;
                } else {
                    $gstTaxableAmount += $lineTotal;
                }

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
            $order->tax_amount   = $totalTax;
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
                'tax_amount'   => $taxAmount,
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
        $verifier = app(\App\Services\Payments\RazorpayVerificationService::class);

        if (!$verifier->verifyCheckoutSignature(
            (string) $request->razorpay_order_id,
            (string) $request->razorpay_payment_id,
            (string) $request->razorpay_signature
        )) {
            return responseError('validation_error', ['Signature verification failed'], 422);
        }

        try {
            $verified = $verifier->fetchAndValidatePayment(
                (string) $request->razorpay_order_id,
                (string) $request->razorpay_payment_id,
                'INR'
            );
            $result = $verifier->settleCapturedPayment(
                $order,
                $verified['order_id'],
                $verified['payment_id'],
                $verified['captured_amount'],
                $verified['currency']
            );
        } catch (\Throwable $e) {
            return responseError('validation_error', [$e->getMessage()], 422);
        }

        return responseSuccess('success', ['Payment verified'], [
            'order_id'        => $order->id,
            'status'          => $result['payment_status'],
            'captured_amount' => $result['captured_amount'],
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
            'payment_status' => 'nullable|in:pending,paid,room_charge',
        ]);

        $owner_id = getOwnerParentId();
        $outletId = (int) (session('active_outlet_id') ?: getCurrentOutletId());
        $query = BarOrder::where('owner_id', $owner_id);
        if ($outletId > 0 && \Illuminate\Support\Facades\Schema::hasColumn('bar_orders', 'outlet_id')) {
            $query->where('outlet_id', $outletId);
        }
        $order = $query->findOrFail($id);

        if ($request->filled('payment_status') && $request->payment_status === 'paid' && $order->payment_status !== 'paid') {
            if (!in_array($order->payment_method, ['cash', 'room_charge', 'offline'], true)) {
                return responseError('payment_verification_required', ['Online payments cannot be marked paid without gateway verification.'], 422);
            }
            $order->paid_amount = $order->total_amount;
        }

        $wasCancelled = $order->status === 'cancelled';
        DB::transaction(function () use ($order, $request, $wasCancelled) {
            $lockedOrder = BarOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();
            if ($request->status === 'cancelled' && !$wasCancelled && $lockedOrder->status !== 'cancelled') {
                app(\App\Services\Bar\BarInventoryService::class)->restoreForOrder($lockedOrder);
            }
            $lockedOrder->status = $request->status;
            if ($request->filled('payment_status')) {
                $lockedOrder->payment_status = $request->payment_status;
            }
            $lockedOrder->save();
        });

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

        $vendor        = Owner::find($order->owner_id);
        $platformFee   = 0.0;
        $vendorAmount  = 0.0;
        $splitAttached = false;

        if ($vendor && $vendor->razorpay_account_id) {
            $commissionType  = gs('platform_commission_type');
            $commissionValue = (float) gs('platform_commission_value');

            $platformFee  = $commissionType === 'percentage'
                ? ($due * $commissionValue) / 100
                : $commissionValue;
            $vendorAmount = $due - $platformFee;

            if ($vendorAmount > 0) {
                $orderData['transfers'] = [[
                    'account'  => $vendor->razorpay_account_id,
                    'amount'   => (int) round($vendorAmount * 100),
                    'currency' => 'INR',
                    'notes'    => [
                        'bar_order_id' => $order->id,
                    ],
                    'on_hold'  => 0,
                ]];
                $splitAttached = true;
            }
        }

        $rzpOrder = $api->order->create($orderData);

        if ($splitAttached) {
            RazorpayTransfer::create([
                'payment_log_id'         => 0,
                'booking_id'             => $order->id,
                'owner_id'               => $vendor->id,
                'amount'                 => $vendorAmount,
                'platform_fee_retained'  => $platformFee,
                'status'                 => 'pending',
            ]);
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
